@extends('layouts.app')
@section('title', 'Admin Update Part Catalog Options')
@section('content')

    <div class="container inner-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Update Part Catalog Options
                    <span class="float-right"><a class="btn btn-primary green-btn"
                                                 href="{{ route('catalog.updatemodeloptions') }}">Reset</a> <a
                            class="btn btn-primary green-btn" href="{{ route('catalog.index') }}">Part Models</a></span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-md-12">
                            <label for="parts"><strong>Manufacturer</strong></label>
                            <select id="parts" class="form-control select2-single select2-hidden-accessible"
                                    name="parts" required>
                                <option value="" disabled selected value>Select Manufacturer</option>
                                @foreach ($data as $key => $catalog)
                                    <option value="{{$catalog->id}}" name="{{$catalog->id}}">{{$catalog->name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="years"><strong>Years</strong></label>
                            <select id="years" class="form-control" name="years" required>
                                <option value="">Select Year</option>
                            </select>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="models"><strong>Model</strong></label>
                            <select id="models" class="form-control" name="models" required>
                                <option value="">Select Model</option>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="models-options"><strong>Model Category</strong></label>
                            <select id="models-options" class="form-control">
                                <option value="">Select Category</option>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <table class="bordered dataTable dataTables_scrollBody" id="part_description">
                                <thead class="thead-dark">
                                <tr>
                                    <th style="background: #232f3e !important;width: 10px;"></th>
                                    <th style="background: #232f3e !important;width: 20px;">ID</th>
                                    <th style="background: #232f3e !important;width: 5px;"></th>
                                    <th style="background: #232f3e !important;width: 60px;">DC Part ID</th>
                                    <th style="background: #232f3e !important;width: 60px;">Mfg Part#</th>
                                    <th style="background: #232f3e !important;width: 60px;">Category</th>
                                    <th style="background: #232f3e !important;width: 230px;">Part Description</th>
                                    <th style="display:none;background: #232f3e !important;">Note</th>
                                    <th style="background: #232f3e !important;width: 50px;">UOM</th>
                                    <th style="background: #232f3e !important;">Qty</th>
                                    <th style="background: #232f3e !important;">Location</th>
                                    <th style="background: #232f3e !important;">Shelf</th>

                                    <th class="text-right" style="background: #232f3e !important;">Dealer Price</th>
                                    <th style="background: #232f3e !important;" class="text-right">MSRP</th>
                                    <th style="background: #232f3e !important;" class="text-right">View</th>
                                    <th style="background: #232f3e !important;" class="text-right">BO</th>
                                    <th style="background: #232f3e !important;" class="text-right">Superseded</th>
                                    <th id="newpart" style="background: #232f3e !important;">Action</th>
                                </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                            <datalist id="locationList"></datalist>
                            <datalist id="shelf_locationList"></datalist>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Attachment Modal -->
    <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="edit-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Edit Model Options</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method='post' action='' enctype="multipart/form-data" id="modelformoptions">
                    <div class="modal-body" id="attachment-body-content">

                        <div class="card text-white bg-dark mb-0">
                            <div class="card-body">

                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">Hullplan Part ID</label>
                                    <input type="text" name="modal-input-partid" class="form-control"
                                           id="modal-input-partid" disabled>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">DC Part ID</label>
                                    <input type="text" name="modal-input-dcpartid" class="form-control"
                                           id="modal-input-dcpartid" disabled>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">Mfg Part #</label>
                                    <input type="text" name="modal-input-mfgpart" class="form-control"
                                           id="modal-input-mfgpart" disabled>
                                </div>
                                <!-- desc -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">Part Description</label>
                                    <input type="text" name="modal-input-desc" class="form-control"
                                           id="modal-input-desc" required>
                                </div>
                                <!-- /desc -->
                                <!-- Take -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-note">Note</label>
                                    <input type="text" name="modal-input-note" class="form-control"
                                           id="modal-input-note">
                                </div>
                                <!-- /Take -->
                                <!-- dealer_price -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-uom">UOM</label>
                                    <input type="text" name="modal-input-uom" class="form-control"
                                           id="modal-input-uom" required>
                                </div>
                                <!-- /dealer_price -->

                                <!-- part_number -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-dealer_price">Dealer Price</label>
                                    <input type="number" name="modal-input-dealer_price" class="form-control"
                                           id="modal-input-dealer_price" required>
                                </div>

                                <!-- retail_price -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-msrp">MSRP</label>
                                    <input type="number" name="modal-input-msrp" class="form-control"
                                           id="modal-input-msrp" required>
                                </div>
                                <!-- /retail_price -->

                                {{--<div class="form-group">
                                    <label class="col-form-label" for="modal-input-image"> Select Image :</label>
                                    <input type='file' name='file' id='file' class='form-control' accept="image/*"
                                           --}}{{--onchange="validateFileType()"--}}{{-- value="tet.jpg"/>
                                </div>--}}


                                <div class="form-group">
                                    <label class="col-form-label"
                                           for="modal-input-id">Superseded:</label>
                                    <select id="modal_edit_superseded" class="form-control"
                                            name="modal_edit_superseded"
                                            required>
                                        {{--<option value="0">Select Superseded</option>--}}
                                    </select>
                                </div>

                                <!-- /part_number -->

                            </div>
                        </div>
                        <input type="hidden" name="modal-input-spec-id" class="form-control" id="modal-input-spec-id"
                               required>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn green-btn" id="edit-submit" data-dismiss="modal">Update
                        </button>
                        <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                    </div>
                </form>

                <!-- ✅ Place Dropzone OUTSIDE the form -->
                <div class="form-group">
                    <label class="col-form-label">Upload Images:</label>
                    <form action="/upload-images-modeloptions" class="dropzone" id="image-dropzone" enctype="multipart/form-data">
                        @csrf
                        <div class="dz-message">Drop files here or click to upload</div>
                    </form>
                </div>

                {{--<div class="table-responsive">
                    <table class="table table-on-create" id="attachment-table"
                           style="margin-top: 30px;">
                    </table>
                </div>--}}

                <!-- Toggle Buttons -->
                <div class="mb-3">
                    <button class="btn btn-sm btn-primary" id="gridViewBtn">Grid View</button>
                    <button class="btn btn-sm btn-secondary" id="listViewBtn">List View</button>
                </div>

                <!-- Grid View Container -->
                <div id="grid-view" class="row"></div>

                <!-- List/Table View Container -->
                <div id="list-view" style="display: none;">
                    <div class="table-responsive">
                        <table class="table table-on-create" id="attachment-table">
                            <thead class="thead-dark table-bordered">
                            <tr>
                                <th></th>
                                <th>ID</th>
                                <th>Created By</th>
                                <th>Date</th>
                                <th>Name</th>
                            </tr>
                            </thead>
                            <tbody id="attachment-table-body">
                            <!-- Table rows from PHP or JS go here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Attachment Modal -->

    <!-- Dropzone CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" rel="stylesheet" />

    <!-- Dropzone JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>

    <script>

        Dropzone.autoDiscover = false;

        let imageDropzone = new Dropzone("#image-dropzone", {
            url: "/upload-images-modeloptions",
            paramName: "file",
            maxFilesize: 50000, // MB
            acceptedFiles: "image/*",
            addRemoveLinks: true,
            dictDefaultMessage: "Drop images here or click to upload",

            init: function () {
                this.on("sending", function (file, xhr, formData) {
                    formData.append("option_id", currentOptionId); // Dynamic option ID
                });

                this.on("success", function (file, response) {
                    this.removeAllFiles(true);

                    let newRow = `
        <tr class="data-row" id="tr_${response.id}">
          <td>
            <a title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this), ${response.id}, 1)" id="attachment-delete">
              <i class="fas fa-trash" style="color: #d52a1a"></i>
            </a>
          </td>
          <td class="c">${response.id}</td>
          <td style="display: none;" class="result_id">${response.id}</td>
          <td class="created_by">${response.created_by}</td>
          <td class="created_from">${response.created_from}</td>
          <td class="image_name">
            <a id="show-attachment-modelsspecs" data-item-id="${response.id}" title="${response.filename}" style="margin: 0 auto;display: inline;cursor:pointer">
              ${response.filename}
            </a>
          </td>
        </tr>
      `;

                    $("#attachment-table").append(newRow);

                    $('#edit-modal').trigger('show.bs.modal');
                });
            }
        });



        function renderGridFromTable() {
            const gridContainer = document.getElementById('grid-view');
            if (!gridContainer) return;
            gridContainer.innerHTML = '';

            document.querySelectorAll('#attachment-table tbody tr').forEach((row, index) => {
                const id = row.querySelector('.result_id')?.textContent.trim();
                const createdBy = row.querySelector('.created_by')?.textContent.trim();
                const createdFrom = row.querySelector('.created_from')?.textContent.trim();
                const imageAnchor = row.querySelector('.image_name a');
                const imageName = imageAnchor?.textContent.trim();
                const imageTitle = imageAnchor?.getAttribute('title');
                const imageUrl =  row.querySelector('.imagefinalname')?.textContent.trim();

                const card = document.createElement('div');
                card.className = 'col-md-3 mb-3';
                card.innerHTML = `
            <div class="card shadow-sm border">
                <img src="${imageUrl}" alt="${imageName}" class="card-img-top" style="height: 180px; object-fit: cover;">
                <div class="card-body p-2">
                    <p class="card-text text-truncate" title="${imageName}">${imageName}</p>
                    <small class="text-muted d-block">By: ${createdBy}</small>
                    <small class="text-muted d-block">Date: ${createdFrom}</small>
                    <div class="text-end mt-1">
                        <a href="javascript:;" onclick="deleteAttachmentRow($(this), ${id}, ${index + 1})" title="Delete">
                            <i class="fas fa-trash text-danger"></i>
                        </a>
                    </div>
                </div>
            </div>
        `;

                gridContainer.appendChild(card);
            });
        }


        // Toggle buttons
        document.getElementById('gridViewBtn').addEventListener('click', () => {
            document.getElementById('grid-view').style.display = 'flex';
            document.getElementById('list-view').style.display = 'none';
        });

        document.getElementById('listViewBtn').addEventListener('click', () => {
            document.getElementById('grid-view').style.display = 'none';
            document.getElementById('list-view').style.display = 'block';
        });

        // Render grid view by default
        document.addEventListener('DOMContentLoaded', renderGridFromTable);
    </script>

    <style>
        #grid-view {
            flex-wrap: wrap;
            gap: 10px;
        }

    </style>


    <!-- Attachment Modal -->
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
                    <a href="/partfile/download/" id="download_attachment">
                        <button type="button" class="btn green-btn" id="image-submit">Download All</button>
                    </a>
                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>


    <!-- Attachment Modal -->
    <div class="modal fade" id="show-child-modal" tabindex="-1" role="dialog" aria-labelledby="show-image-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="show-image-modal-label">Parent Child</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method='post' action='' enctype="multipart/form-data" id="parentchildselect">
                    <div class="card text-white bg-dark mb-0">

                        <input type="hidden" id="parent" name="parent">
                        <select class="add-multiple-childs" name="childs[]" multiple="multiple">
                        </select>

                    </div>

                </form>


                <div class="modal-footer">
                    <button type="submit" class="btn green-btn" id="edit-child" data-dismiss="modal">Save</button>
                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="partModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Part Associations</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                </div>
                <div class="modal-body" id="partModalBody">
                    <!-- Loaded dynamically -->
                </div>
            </div>
        </div>
    </div>

    <style>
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
    </style>

    {{-- <div id="overlay">
         <div class="cv-spinner">
             <span class="spinner"></span>
         </div>
     </div>--}}
    @push('style')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
        <style type="text/css">
            .dt-body-nowrap {
                white-space: nowrap;
            }
        </style>
        <style type="text/css">
            .bordered.dataTable.dataTables_scrollBody {
                border: none;
            }

            .bordered.dataTables_scrollBody.no-footer.dataTable {
                border: 1px solid #676a6c;
                border-top: none;
                border-radius: 8px;
            }

            .dataTables_scrollBody {
                /*border-left: solid 1px #676a6c;*/
                /*border-right: solid 1px #676a6c;*/
                /*border-bottom: solid 1px #676a6c;*/
                border-radius: 8px 8px 8px 8px;
            }

            table.dataTable thead th:last-child {
                border-right: none !important;
            }

            .table.table-hover td {
                border-top-width: 0;
                border-left-width: 0;
                border-right: 1px solid #dee2e6;
                border-bottom: 1px solid #dee2e6;
            }

            /* This is the important CSS */
            table.dataTable {
                table-layout: fixed;
                width: 100%;
                white-space: nowrap;
                overflow: hidden;
                font-size: 13px;

            }

            table.dataTable th {
                white-space: nowrap;
                overflow: hidden;
            }

            table.dataTable td {
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            /* CSS below is for appearance only */

            table.dataTable thead th {
                text-align: left;

                padding-top: 0.85rem; /* Centering the text */
                padding-bottom: 0.5rem; /* Centering the text */
                white-space: nowrap !important;
            }

            /*For color change*/
            table.dataTable thead th, table.dataTable thead td {
                background: #232f3e !important;
            }

            table.bordered th {
                border-right: 1px solid whitesmoke;
            }


            table.bordered th:last-child {
                border-right-width: 0;
            }

            table.bordered td {
                border-top-width: 0;
                border-left-width: 0;
                border-right: 1.5px solid #dee2e6;
                border-bottom: 1px solid #dee2e6;
            }

            table.bordered td:last-child {
                border-right-width: 0;
            }

            .dataTables_scrollHead {
                background: transparent !important;
                border-left: none !important;
                border-right: none !important;
                border-top-left-radius: 5px;
                border-top-right-radius: 5px;
            }

            table.dataTable thead th, table.dataTable thead td {
                border-bottom: none !important;
            }

            #delete_status {
                margin-top: 9px !important;
            }

            .toolbar span {
                color: #1a4d80;
            }

            .container.inner-main th {
                /*border-radius: 6px !important;*/
            }

            .container th {
                /*border-radius: 6px !important;*/
            }

            .dataTables_wrapper .dataTables_filter {
                float: right;
                text-align: right;
                color: #1a4d80 !important;
            }

            #part_description_filter [type="search"] {
                outline-offset: -2px;
                -webkit-appearance: none;
                border: 2px solid #232f3e !important;
                box-shadow: 3px 3px 5px #ccc;
                border-radius: 5px;
            }

            #part_description_filter label {
                color: #1a4d80;
            }

            #part_description_filter:focus-visible {
                outline: none !important;
            }

            #part_description_filter input:focus-visible {
                outline: none !important;
            }

            .dataTables_scrollHead table {
                border: none;
                margin-top: 0px !important;
            }

            .dataTables_scrollHead thead th {
                border-top: none;
                border-bottom: none;
            }

            .dataTables_scrollHeadInner, .table {
                width: 100% !important
            }


            .dataTables_scrollBody {

                /*border-left: solid 1px #676a6c;*/
                /*border-right: solid 1px #676a6c;*/
                /*border-bottom: solid 1px #676a6c;*/

            }

            th, td {
                white-space: nowrap;
            }

            .container.boat-orders-new table.dataTable tbody td a {

                text-align: center !important;
                float: none !important;
            }

            .ui-widget-header {
                border: none;
                background: transparent;
                color: #333333;
                font-weight: bold;
            }

            #editable_next {
                color: #fff !important;
            }

            .ui-state-disabled, .ui-widget-content .ui-state-disabled, .ui-widget-header .ui-state-disabled {
                opacity: 100% !important;
                filter: Alpha(Opacity=35);
                background-image: none;
            }

            #editable_previous {
                color: #fff !important;
                background: #000;
            }

            .dataTables_wrapper .dataTables_paginate .fg-button {
                box-sizing: border-box;
                display: inline-block;
                min-width: 1.5em;
                padding: .5em;
                margin-left: 2px;
                text-align: center;
                text-decoration: none !important;
                cursor: pointer;
                *cursor: hand;
                border: 1px solid transparent;
                background: #000 !important;
                color: #fff !important;
            }

            @media all and (max-width: 450px) {
                #advance_filter .col-sm-12.row {
                    padding-right: 0;
                }

                .dropdown-menu li {
                    margin: 5px 10px;
                }

                .dropdown-menu[x-placement^="bottom"], .dropdown-menu[x-placement^="left"], .dropdown-menu[x-placement^="right"], .dropdown-menu[x-placement^="top"] {
                    right: auto;
                    bottom: auto;
                    columns: auto 1 !important;
                    width: 90% !important;
                }

                .dropdown-menu.show li {
                    display: block;
                    margin: 5px 10px;
                }

                .container.boat-orders-new .btn.btn-default.btn-sm.dropdown-toggle {
                    width: 100%;
                    left: -21px !important;
                    position: relative;
                    padding: 10px;
                }
            }

            @media screen and (max-width: 410px) {
                table.dataTable thead th {
                    text-align: left;
                    padding-top: 0.85rem;
                    padding-bottom: 0.5rem;
                    white-space: nowrap !important;
                    width: 200px !important;
                }
            }

            @media all and (max-width: 450px) {
                table.dataTable thead th {
                    width: 200px !important;
                }
            }

            .container.inner-main.main-admindash table.dataTable thead th, table.dataTable thead td {
                background: #232f3e !important;
                border-right: 1.5px solid #fff;
                color: #fff;
                border-radius: 0px;
                border-left: none;
                border-top: none;
                border-bottom: none;

            }

            .dataTables_scrollHeadInner .bordered.dataTable.no-footer {
                border: 1px solid #000;
                border-radius: 8px 8px 0 0;
                border-top: none;
            }

            table tr:first-child th:last-child {
                border-right: 1px solid #000 !important;
            }

            .dataTables_scroll th:first-child {
                border-radius: 6px 0 0 0 !important;
            }

            .dataTables_scroll th:last-child {
                border-radius: 0px 6px 0 0 !important;
            }

            .table .thead-dark th {
                color: #fff;
                background-color: #2162a3;
                border-right: 1px solid #fff;
                border-radius: 0px;
                border-bottom: none;
                border-top: none;
                border-left: none;
                padding: 10px 18px;
            }

            table.dataTable thead th, table.dataTable thead td {
                /* background: #1a4d80 !important; */
                /* background: linear-gradient(0deg, rgb(10, 50, 99) 0%, rgb(24, 101, 163) 50%, rgb(12, 49, 92) 100%) !important; */
                border-right: 1.5px solid #fff;
                color: #fff;
                border-radius: 0px;
                border-left: none;
                border-top: none;
                border-bottom: none;
            }

            .dataTables_wrapper.no-footer .dataTables_scrollBody {
                border-bottom: 1px solid #676a6c;
                border-radius: 0 0 8px 8px;
            }

            .view {
                text-align: center;
            }

        </style>
    @endpush

    @push('scripts')
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>



        <script>

            $(document).on('click', '.open-part-modal', function () {
                const partId = $(this).data('part-id');
                const manufacturerId = $(this).data('manufacturer-id');
                openPartModal(partId, manufacturerId); // This will load and show the modal
            });

            function openPartModal(partId, manufacturerId) {
                reloadPartModal(partId, manufacturerId);
                $('#partModal').modal('show');
            }

            function reloadPartModal(partId, manufacturerId) {
                $.get('/part-years-models', {
                    part_desc_id: partId,
                    manufacturer_id: manufacturerId
                }, function (html) {
                    $('#partModalBody').html(html);
                });
            }


            $(document).on('click', '.remove-part-year', function () {
                const yearId = $(this).data('year-id');
                const partId = $(this).data('part-id');
                const manufacturerId = $(this).data('manufacturer-id');

                if (!confirm('Remove this part from the selected year?')) return;

                $.post('/remove-part-from-year', {
                    year_id: yearId,
                    part_desc_id: partId,
                    manufacturer_id: manufacturerId,
                    _token: $('meta[name="csrf-token"]').attr('content')
                }, function () {
                    reloadPartModal(partId, manufacturerId);
                });
            });

            $(document).on('click', '.remove-part-model', function () {
                const modelId = $(this).data('model-id');
                const partId = $(this).data('part-id');
                const manufacturerId = $(this).data('manufacturer-id');

                if (!confirm('Remove this part from the selected model?')) return;

                $.post('/remove-part-from-model', {
                    model_id: modelId,
                    part_desc_id: partId,
                    manufacturer_id: manufacturerId,
                    _token: $('meta[name="csrf-token"]').attr('content')
                }, function () {
                    reloadPartModal(partId, manufacturerId);
                });
            });

            $('#parts').select2({
                placeholder: "Select Manufacturer",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                sorter: function (data) {
                    return data.sort(function (a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                },
                //theme: 'classic',
            });
            $('#years').select2({
                placeholder: "Select Year",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                // sorter: function(data) {
                //     return data.sort(function(a, b) {
                //         return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                //     });
                // }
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
                },


            });
            $('#models-options').select2({
                placeholder: "Select Category",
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


            $('#modalyears').select2({
                placeholder: "Select Year",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                // sorter: function(data) {
                //     return data.sort(function(a, b) {
                //         return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                //     });
                // }
            });
            $('#modalmodels').select2({
                placeholder: "Select Model",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                sorter: function (data) {
                    return data.sort(function (a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                },


            });
            $('#modalmodels-options').select2({
                placeholder: "Select Category",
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
            /**
             * for showing edit item popup
             */
            $(document).on('click', "#edit-item", function () {
                $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#edit-modal').modal(options)
            })

            $(document).on('click', "#show-image", function () {
                $(this).addClass('show-image-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#show-image-modal').modal(options)
            })

            $(document).on('click', "#child-item", function () {
                $(this).addClass('child-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#show-child-modal').modal(options)
            })

            $('#show-child-modal').on('show.bs.modal', function () {


                var el = $(".child-item-trigger-clicked"); // See how its usefull right here?
                var row = el.closest(".data-row");

                // get the data
                var parent_id = el.data('item-id');
                console.log(parent_id);
                $("#parent").val(parent_id);
// $('.add-multiple-childs').select2();

                $.ajax({
                    url: "{{url('ParentChildDD/drop-down')}}",
                    type: "POST",
                    data: {
                        partmanufacture: $('#parts').val(),
                        year_id: $('#years').val(),
                        model_id: $('#models').val(),
                        category_id: $('#models-options').val(),
                        parent_id: parent_id,
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'json',
                    success: function (res) {
                        $(".add-multiple-childs").html('');
                        var $exampleMulti = $(".add-multiple-childs").select2();
                        $exampleMulti.html('');

                        // $('.add-multiple-childs').html(res);
                        // console.log(res.childarray);
                        $.each(res.partsarray, function (key, value) {


                            $(".add-multiple-childs").append('<option value="' + value
                                .id + '" >' + value.mfg_part + ' - ' + value.part_description + '</option>');
                        });
                        $exampleMulti.val(res.childarray);


                    }
                });


                $('#edit-child').one('click', function (event) {

                    var data = new FormData(document.getElementById("parentchildselect"));
                    $.ajax({
                        url: "{{url('PartsPCRelation/parentchild')}}",
                        type: "POST",
                        data: data,
                        enctype: 'multipart/form-data',
                        processData: false,  // tell jQuery not to process the data
                        contentType: false,   // tell jQuery not to set contentType
                        dataType: "json",
                        success: function (res) {


                        }
                    });
                });
            })

            $('#show-child-modal').on('hide.bs.modal', function () {
                $('.child-item-trigger-clicked').removeClass('child-item-trigger-clicked')
                $(".add-multiple-childs").html('');
            })


            function format(d) {
                // `d` is the original data object for the row
                //console.log(d);
                var parent_id = d.id;
                //  console.log(parent_id);
                var childtable = '';

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: '/Parts/fetchChildCatalog',
                    type: 'POST',
                    async: false,
                    data: {
                        part_id: parent_id,
                    },
                    success: function (result) {

                        childtable = result;

                    }
                });

                return childtable;
            }


            $(document).ready(function () {
                /*$(document)
                    .ajaxStart(function(){
                        $("#overlay").fadeIn();
                    })
                    .ajaxStop(function(){
                        $("#overlay").fadeOut();
                    });*/


                $(document).on('click', ".check-item", function () {
                    var id = $(this).attr('data-item-id');
                    var isChecked = $(this).is(":checked");

                    var show = 0;

                    if (isChecked === true) {
                        show = 1;
                    }
                    var conf = confirm("Are you sure you want to Show/Hide Part ?");

                    if (conf == true) {
                        $.ajax({
                            url: '/parts/update-parts-view',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                part_id: id,
                                show: show,
                            },
                            success: function (res) {

                            }
                        });

                    }

                });


                $(document).on('click', ".back-order", function (e) {
                    e.preventDefault();
                    var id = $(this).attr('data-item-id');
                    var isChecked = $(this).is(":checked");

                    var show = 0;

                    if (isChecked === true) {
                        show = 1;
                    }
                    var conf = confirm("Are you sure you want to put Part # " + id + " on Back Order");

                    if (conf == true) {

                        $.ajax({
                            url: '/parts/update-parts-backorder',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                part_id: id,
                                show: show,
                            },
                            success: function (res) {

                                if (res.show == "0") {
                                    $("#backorder" + id).prop('checked', false);
                                } else {

                                    $("#backorder" + id).prop('checked', true);
                                }
                            }
                        });

                    }

                });

                // Add event listener for opening and closing details
                $('#part_description tbody').on('click', 'td.details-control', function () {
                    var tr = $(this).closest('tr');
                    var table = $('#part_description').DataTable();
                    var row = table.row(tr);

                    if (row.child.isShown()) {
                        // This row is already open - close it
                        row.child.hide();
                        tr.removeClass('shown');
                    } else {
                        //  console.log(row.data());
                        table.rows().every(function () {
                            var row = this;
                            if (row.child.isShown()) {
                                row.child.hide();
                                $(this.node()).removeClass('shown');
                                // disable close child rows button
                                //   $(".close-child-rows").addClass("disable-button");
                            }
                        });
                        // Open this row
                        row.child(format(row.data())).show();
                        tr.addClass('shown');
                    }
                });



                $('#parts').on('change', function () {
                    var idBoat = this.value;
                    $("#years").html('');
                    $("#models").html('');
                    $("#models-options").html('');
                    $.ajax({
                        url: '/parts/fetch-part-years',
                        type: 'POST',
                        data: {
                            manufacturer_id: idBoat,
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {


                            $('#part_description').DataTable().destroy();
                            //  $("#parts").prop("disabled", true);


                            $('#years').html('<option value="">Select Year</option>');
                            $.each(result, function (key, value) {
                                $("#years").append('<option value="' + value
                                    .id + '">' + value.year + '</option>');
                            });

                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });

                            $('#newpart').html('');
                            if ($('#parts').val() != "") {

                                $('#newpart').html('<a type="button" class="btn-info btn-sm" id="add-item" data-item-id="0" style="margin: 0 auto;display: block;width: 35px;" title="Add New"><i class="fas fa-plus"></i></a>');
                            }
// Fetch and append location options once

                            var table = $('#part_description').DataTable({
                                "order": [[1, "asc"]],
                                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                processing: true,
                                serverSide: false,
                                ajax: {
                                    url: "{{ route('partsdescription.search') }}",
                                    method: 'POST',
                                    dataType: "json",
                                    data: function (d) {
                                        d.partmanufacture = $('#parts').val(),
                                            d.search = $('input[type="search"]').val()
                                    }
                                },
                                columns: [
                                    {
                                        "className": 'details-control',
                                        "orderable": false,
                                        "searchable": false,
                                        "data": "parentchild",
                                        "defaultContent": ''
                                    },
                                    {data: 'id', name: 'id'},
                                    {data: 'image', name: 'image'},
                                    {data: "dc_part_id", name: "dc_part_id", className: "dc_part_id"},
                                    {data: 'mfg_part', name: 'mfg_part', className: "mfg_part"},
                                    {data: 'category', name: 'category'},
                                    {data: 'part_description', className: "description"},
                                    {data: 'note', name: 'note', className: 'note',visible:false},
                                    {data: 'uom', name: 'uom', className: 'uom'},
                                    //{data: 'qty', name: 'qty'},
                                    {
                                        data: 'qty',
                                        name: 'qty',
                                        className: 'quantity',
                                        render: function (data, type, row) {
                                            return `
          <span class="editable-text" data-field="qty" data-id="${row.id}" style="cursor:pointer;">${data}</span>
          <input type="number" class="form-control editable-input d-none" data-field="qty" value="${data}" data-id="${row.id}" style="width: 70px;" />
        `;
                                        }
                                    },
                                    {
                                        data: 'location',
                                        name: 'location',
                                        className: 'location',
                                        render: function (data, type, row) {
                                            const value = data ?? '';
                                            return `
                            <div>
                                <span class="editable-text" data-field="location" data-id="${row.id}" style="cursor:pointer;">${value || '&nbsp; &nbsp; &nbsp;'}</span>
                                <input type="text" class="form-control editable-input d-none" data-field="location" value="${value}" data-id="${row.id}" list="locationList" style="width: 100px;" />
                            </div>
                        `;
                                        }
                                    },
                                    {
                                        data: 'shelf_location',
                                        name: 'shelf_location',
                                        className: 'shelf_location',
                                        render: function (data, type, row) {
                                            const value = data ?? '';
                                            return `
                            <div>
                                <span class="editable-text" data-field="shelf_location" data-id="${row.id}" style="cursor:pointer;">${value || '&nbsp; &nbsp; &nbsp;'}</span>
                                <input type="text" class="form-control editable-input d-none" data-field="shelf_location" value="${value}" data-id="${row.id}" list="shelf_locationList" style="width: 100px;" />
                            </div>
                        `;
                                        }
                                    },

                                    {
                                        data: 'dealer_price',
                                        name: 'dealer_price',
                                        className: 'dealer_price text-right'
                                    },
                                    {data: 'msrp', name: 'msrp', className: 'msrp text-right'},
                                    {data: 'view', name: 'view', className: 'view'},
                                    {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                                    {data: 'supersed', name: 'Superseded', className: 'supersed'},
                                    {data: 'action', name: 'action', orderable: false, searchable: false},

                                ],
                                createdRow: function (row, data, dataIndex) {
                                    $(row).addClass('data-row');
                                },
                                "initComplete": function (settings, json) {

                                    var allparts = json.data;

                                    var optiontoappend = '';
                                    for (i = 0; i < allparts.length; i++) {
                                        // console.log(allparts[i].id);
                                        optiontoappend += '<option value="' + allparts[i].id + '" >' + allparts[i].mfg_part + ' ' + allparts[i].part_description + ' ' + allparts[i].uom + '</option>'
                                    }

                                    $('#modal_edit_superseded').html(optiontoappend);


                                    $("#modal_edit_superseded").select2({ placeholder: "Select Superseded",});

                                    $('#modal_add_superseded').html(optiontoappend);


                                    $("#modal_add_superseded").select2({ placeholder: "Select Superseded",});

                                    // Initialize datalist for inputs after table is rendered
                                    $(".editable-input").each(function() {
                                        const field = $(this).data('field');
                                        $(this).attr('list', `${field}List`);
                                    });

                                    //do whatever
                                },
                            });

                        }

                    });

                });
                let allLocations = [];
                let allShelfLocations = [];
                loadDatalistValues();
                function loadDatalistValues() {
                    $.ajax({
                        url: '/parts/unique-locations',
                        method: 'GET',
                        success: function(response) {
                            // Assuming response contains both locations and shelf locations
                            allLocations = response.locations;
                            allShelfLocations = response.shelf_locations;
                            // response should have location and shelf_location arrays
                            if (response.locations) {
                                populateDatalist('locationList', allLocations);
                            }
                            if (response.shelf_locations) {
                                populateDatalist('shelf_locationList', allShelfLocations);
                            }
                        },
                        error: function(xhr) {
                            console.error('Failed to load datalist values', xhr);
                        }
                    });
                }

                function populateDatalist(listId, items) {
                    var datalist = document.getElementById(listId);
                    datalist.innerHTML = ''; // Clear previous options

                    items.forEach(function(item) {
                        if (item && item.trim() !== "") {
                            var option = document.createElement('option');
                            option.value = item;
                            datalist.appendChild(option);
                        }
                    });
                }


                $('#years').on('change', function () {
                    var year_id = this.value;
                    var manufacture_id = $('#parts').val();

                    $("#models").html('');
                    $("#models-options").html('');
                    $.ajax({
                        url: "{{url('/parts/fetch-models-parts')}}",
                        type: "POST",
                        data: {
                            year_id: year_id,
                            manufacture_id: manufacture_id,
                            _token: '{{csrf_token()}}'
                        },
                        dataType: 'json',
                        success: function (res) {
                            $('#models').html('<option value="">Select Model</option>');
                            $.each(res, function (key, value) {
                                $("#models").append('<option value="' + value
                                    .id + '">' + value.name + '</option>');
                            });

                            $("#parts").prop("disabled", true);

                            $('#part_description').DataTable().destroy();

                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });

                            $('#newpart').html('');
                            if ($('#parts').val() != "" && $('#years').val() != "") {

                                $('#newpart').html('<a type="button" class="btn-info btn-sm" id="add-item" data-item-id="0" style="margin: 0 auto;display: block;width: 35px;" title="Add New"><i class="fas fa-plus"></i></a>');
                            }

                            var table = $('#part_description').DataTable({
                                "order": [[1, "asc"]],
                                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                processing: true,
                                serverSide: false,
                                ajax: {
                                    url: "{{ route('partsdescription.search') }}",
                                    method: 'POST',
                                    data: function (d) {
                                        d.partmanufacture = $('#parts').val(),
                                            d.year_id = $('#years').val(),
                                            d.search = $('input[type="search"]').val()
                                    }
                                },
                                columns: [
                                    {
                                        "className": 'details-control',
                                        "orderable": false,
                                        "searchable": false,
                                        "data": "parentchild",
                                        "defaultContent": ''
                                    },
                                    {data: 'id', name: 'id'},
                                    {data: 'image', name: 'image'},
                                    {data: "dc_part_id", name: "dc_part_id", className: "dc_part_id"},
                                    {data: 'mfg_part', name: 'mfg_part', className: "mfg_part"},
                                    {data: 'category', name: 'category'},
                                    {data: 'part_description', className: "description"},
                                    {data: 'note', name: 'note', className: 'note',visible:false},
                                    {data: 'uom', name: 'uom', className: 'uom'},
                                    //{data: 'qty', name: 'qty'},
                                    {
                                        data: 'qty',
                                        name: 'qty',
                                        className: 'quantity',
                                        render: function (data, type, row) {
                                            return `
      <span class="qty-text" data-id="${row.id}" style="cursor:pointer;">${data}</span>
      <input type="number" class="form-control input-qty d-none" value="${data}" data-id="${row.id}" style="width: 70px;" />
    `;
                                        }
                                    },
                                    {
                                        data: 'location',
                                        name: 'location',
                                        className: 'location',
                                        render: function (data, type, row) {
                                            const value = data ?? '';
                                            return `
                            <div>
                                <span class="editable-text" data-field="location" data-id="${row.id}" style="cursor:pointer;">${value || '&nbsp; &nbsp; &nbsp;'}</span>
                                <input type="text" class="form-control editable-input d-none" data-field="location" value="${value}" data-id="${row.id}" list="locationList" style="width: 100px;" />
                            </div>
                        `;
                                        }
                                    },
                                    {
                                        data: 'shelf_location',
                                        name: 'shelf_location',
                                        className: 'shelf_location',
                                        render: function (data, type, row) {
                                            const value = data ?? '';
                                            return `
                            <div>
                                <span class="editable-text" data-field="shelf_location" data-id="${row.id}" style="cursor:pointer;">${value || '&nbsp; &nbsp; &nbsp;'}</span>
                                <input type="text" class="form-control editable-input d-none" data-field="shelf_location" value="${value}" data-id="${row.id}" list="shelf_locationList" style="width: 100px;" />
                            </div>
                        `;
                                        }
                                    },

                                    {
                                        data: 'dealer_price',
                                        name: 'dealer_price',
                                        className: 'dealer_price text-right'
                                    },
                                    {data: 'msrp', name: 'msrp', className: 'msrp text-right'},
                                    {data: 'view', name: 'view', className: 'view'},
                                    {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                                    {data: 'supersed', name: 'Superseded', className: 'supersed'},
                                    {data: 'action', name: 'action', orderable: false, searchable: false},

                                ],
                                createdRow: function (row, data, dataIndex) {
                                    $(row).addClass('data-row');
                                },
                                "initComplete": function (settings, json) {

                                    var allparts = json.data;

                                    var optiontoappend = '';
                                    for (i = 0; i < allparts.length; i++) {
                                        // console.log(allparts[i].id);
                                        optiontoappend += '<option value="' + allparts[i].id + '" >' + allparts[i].mfg_part + ' ' + allparts[i].part_description + ' ' + allparts[i].uom + '</option>'
                                    }

                                    $('#modal_edit_superseded').html(optiontoappend);


                                    $("#modal_edit_superseded").select2({ placeholder: "Select Superseded",});

                                    $('#modal_add_superseded').html(optiontoappend);


                                    $("#modal_add_superseded").select2({ placeholder: "Select Superseded",});

                                    //do whatever
                                },
                            });
                        }
                    });
                });

                $('#models').on('change', function () {

                    var model_id = this.value;

                    var year_id = $('#years').val();
                    var manufacture_id = $('#parts').val();
                    $('#part_description').DataTable().destroy();
                    if (model_id != "") {
                        $.ajax({
                            url: "{{url('/product/fetch-models-parts-catalog')}}",
                            type: "POST",
                            data: {
                                year_id: year_id,
                                manufacture_id: manufacture_id,
                                model_id: model_id,
                                _token: '{{csrf_token()}}'
                            },
                            dataType: 'json',
                            success: function (res) {
                                $('#models-options').html('<option value="">Select Model Category</option>');
                                //  $('#models-options').append('<option value="newmodeloptions">Add New</option>');
                                $.each(res.modelsoptions, function (key, value) {
                                    $("#models-options").append('<option value="' + value
                                        .id + '">' + value.category + '</option>');
                                });
                                $("#years").prop("disabled", true);

                                $('#part_description').DataTable().destroy();

                                $.ajaxSetup({
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    }
                                });

                                $('#newpart').html('');
                                if ($('#parts').val() != "" && $('#years').val() != "" && $('#models').val() != "") {

                                    $('#newpart').html('<a type="button" class="btn-info btn-sm" id="add-item" data-item-id="0" style="margin: 0 auto;display: block;width: 35px;" title="Add New"><i class="fas fa-plus"></i></a>');
                                }

                                var table = $('#part_description').DataTable({
                                    "order": [[1, "asc"]],
                                    "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                    processing: true,
                                    serverSide: false,
                                    ajax: {
                                        url: "{{ route('partsdescription.search') }}",
                                        method: 'POST',
                                        data: function (d) {
                                            d.partmanufacture = $('#parts').val(),
                                                d.year_id = $('#years').val(),
                                                d.model_id = $('#models').val(),
                                                d.search = $('input[type="search"]').val()
                                        }
                                    },
                                    columns: [
                                        {
                                            "className": 'details-control',
                                            "orderable": false,
                                            "searchable": false,
                                            "data": "parentchild",
                                            "defaultContent": ''
                                        },
                                        {data: 'id', name: 'id'},
                                        {data: 'image', name: 'image'},
                                        {data: "dc_part_id", name: "dc_part_id", className: "dc_part_id"},
                                        {data: 'mfg_part', name: 'mfg_part', className: "mfg_part"},
                                        {data: 'category', name: 'category'},
                                        {data: 'part_description', className: "description"},
                                        {data: 'note', name: 'note', className: 'note',visible:false},
                                        {data: 'uom', name: 'uom', className: 'uom'},
                                        //{data: 'qty', name: 'qty'},
                                        {
                                            data: 'qty',
                                            name: 'qty',
                                            className: 'quantity',
                                            render: function (data, type, row) {
                                                return `
      <span class="qty-text" data-id="${row.id}" style="cursor:pointer;">${data}</span>
      <input type="number" class="form-control input-qty d-none" value="${data}" data-id="${row.id}" style="width: 70px;" />
    `;
                                            }
                                        },
                                        {
                                            data: 'location',
                                            name: 'location',
                                            className: 'location',
                                            render: function (data, type, row) {
                                                const value = data ?? '';
                                                return `
                            <div>
                                <span class="editable-text" data-field="location" data-id="${row.id}" style="cursor:pointer;">${value || '&nbsp; &nbsp; &nbsp;'}</span>
                                <input type="text" class="form-control editable-input d-none" data-field="location" value="${value}" data-id="${row.id}" list="locationList" style="width: 100px;" />
                            </div>
                        `;
                                            }
                                        },
                                        {
                                            data: 'shelf_location',
                                            name: 'shelf_location',
                                            className: 'shelf_location',
                                            render: function (data, type, row) {
                                                const value = data ?? '';
                                                return `
                            <div>
                                <span class="editable-text" data-field="shelf_location" data-id="${row.id}" style="cursor:pointer;">${value || '&nbsp; &nbsp; &nbsp;'}</span>
                                <input type="text" class="form-control editable-input d-none" data-field="shelf_location" value="${value}" data-id="${row.id}" list="shelf_locationList" style="width: 100px;" />
                            </div>
                        `;
                                            }
                                        },
                                        {
                                            data: 'dealer_price',
                                            name: 'dealer_price',
                                            className: 'dealer_price text-right'
                                        },
                                        {data: 'msrp', name: 'msrp', className: 'msrp text-right'},
                                        {data: 'view', name: 'view', className: 'view'},
                                        {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                                        {data: 'supersed', name: 'Superseded', className: 'supersed'},
                                        {data: 'action', name: 'action', orderable: false, searchable: false},

                                    ],
                                    createdRow: function (row, data, dataIndex) {
                                        $(row).addClass('data-row');
                                    },
                                    "initComplete": function (settings, json) {

                                        var allparts = json.data;

                                        var optiontoappend = '';
                                        for (i = 0; i < allparts.length; i++) {
                                            // console.log(allparts[i].id);
                                            optiontoappend += '<option value="' + allparts[i].id + '" >' + allparts[i].mfg_part + ' ' + allparts[i].part_description + ' ' + allparts[i].uom + '</option>'
                                        }

                                        $('#modal_edit_superseded').html(optiontoappend);


                                        $("#modal_edit_superseded").select2({ placeholder: "Select Superseded",});

                                        $('#modal_add_superseded').html(optiontoappend);


                                        $("#modal_add_superseded").select2({ placeholder: "Select Superseded",});
                                        //do whatever
                                    },
                                });
                            }
                        });
                    }
                });

                $('#models-options').on('change', function () {

                    $('#part_description').DataTable().destroy();

                    $("#models").prop("disabled", true);

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $('#newpart').html('');
                    if ($('#parts').val() != "" && $('#years').val() != "" && $('#models').val() != "" && $('#models-options').val() != "") {

                        $('#newpart').html('<a type="button" class="btn-info btn-sm" id="add-item" data-item-id="0" style="margin: 0 auto;display: block;width: 35px;" title="Add New"><i class="fas fa-plus"></i></a>');
                    }


                    var table = $('#part_description').DataTable({
                        "order": [[1, "asc"]],
                        "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                        processing: true,
                        serverSide: false,
                        ajax: {
                            url: "{{ route('partsdescription.search') }}",
                            method: 'POST',
                            data: function (d) {
                                d.partmanufacture = $('#parts').val(),
                                    d.year_id = $('#years').val(),
                                    d.model_id = $('#models').val(),
                                    d.category_id = $('#models-options').val(),
                                    d.search = $('input[type="search"]').val()
                            }
                        },
                        columns: [
                            {
                                "className": 'details-control',
                                "orderable": false,
                                "searchable": false,
                                "data": "parentchild",
                                "defaultContent": ''
                            },
                            {data: 'id', name: 'id'},
                            {data: 'image', name: 'image'},
                            {data: "dc_part_id", name: "dc_part_id", className: "dc_part_id"},
                            {data: 'mfg_part', name: 'mfg_part', className: "mfg_part"},
                            {data: 'category', name: 'category'},
                            {data: 'part_description', className: "description"},
                            {data: 'note', name: 'note', className: 'note',visible:false},
                            {data: 'uom', name: 'uom', className: 'uom'},
                            //{data: 'qty', name: 'qty'},
                            {
                                data: 'qty',
                                name: 'qty',
                                className: 'quantity',
                                render: function (data, type, row) {
                                    return `
      <span class="qty-text" data-id="${row.id}" style="cursor:pointer;">${data}</span>
      <input type="number" class="form-control input-qty d-none" value="${data}" data-id="${row.id}" style="width: 70px;" />
    `;
                                }
                            },
                            {
                                data: 'location',
                                name: 'location',
                                className: 'location',
                                render: function (data, type, row) {
                                    const value = data ?? '';
                                    return `
                            <div>
                                <span class="editable-text" data-field="location" data-id="${row.id}" style="cursor:pointer;">${value || '&nbsp; &nbsp; &nbsp;'}</span>
                                <input type="text" class="form-control editable-input d-none" data-field="location" value="${value}" data-id="${row.id}" list="locationList" style="width: 100px;" />
                            </div>
                        `;
                                }
                            },
                            {
                                data: 'shelf_location',
                                name: 'shelf_location',
                                className: 'shelf_location',
                                render: function (data, type, row) {
                                    const value = data ?? '';
                                    return `
                            <div>
                                <span class="editable-text" data-field="shelf_location" data-id="${row.id}" style="cursor:pointer;">${value || '&nbsp; &nbsp; &nbsp;'}</span>
                                <input type="text" class="form-control editable-input d-none" data-field="shelf_location" value="${value}" data-id="${row.id}" list="shelf_locationList" style="width: 100px;" />
                            </div>
                        `;
                                }
                            },
                            {data: 'dealer_price', name: 'dealer_price', className: 'dealer_price text-right'},
                            {data: 'msrp', name: 'msrp', className: 'msrp text-right'},
                            {data: 'view', name: 'view', className: 'view'},
                            {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                            {data: 'supersed', name: 'Superseded', className: 'supersed'},
                            {data: 'action', name: 'action', orderable: false, searchable: false},

                        ],
                        createdRow: function (row, data, dataIndex) {
                            $(row).addClass('data-row');
                        },
                        "initComplete": function (settings, json) {

                            var allparts = json.data;

                            var optiontoappend = '';
                            for (i = 0; i < allparts.length; i++) {
                                // console.log(allparts[i].id);
                                optiontoappend += '<option value="' + allparts[i].id + '" >' + allparts[i].mfg_part + ' ' + allparts[i].part_description + ' ' + allparts[i].uom + '</option>'
                            }

                            $('#modal_edit_superseded').html(optiontoappend);


                            $("#modal_edit_superseded").select2({ placeholder: "Select Superseded",});

                            $('#modal_add_superseded').html(optiontoappend);


                            $("#modal_add_superseded").select2({ placeholder: "Select Superseded",});
                            //do whatever
                        },
                    });
                });

                // When clicking on span: show input
                $('#part_description tbody').on('click', '.editable-text', function () {
                    const $span = $(this);
                    const $input = $span.closest('td').find('.editable-input');

                    $span.addClass('d-none');
                    $input.removeClass('d-none').focus().select();
                });


// When blur or Enter key: save
                $('#part_description tbody').on('blur', '.editable-input', function () {
                    saveQty($(this));
                });

                $('#part_description tbody').on('keydown', '.editable-input', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        $(this).blur(); // Trigger save
                    }
                });


                function saveQty($input) {
                    const newValue = $input.val();
                    const partId = $input.data('id');
                    const field = $input.data('field');
                    const $span = $input.siblings('.editable-text');
                    const oldValue = $span.text().trim();

                    // If nothing changed
                    if (newValue == oldValue) {
                        $span.removeClass('d-none');
                        $input.addClass('d-none');
                        return;
                    }

                    // Validate quantity separately
                    if (field === 'qty' && newValue < 0) {
                        alert("Quantity cannot be negative.");
                        $input.val(oldValue);
                        return;
                    }

                    $.ajax({
                        url: '/parts/update-qty', // You should create this route
                        method: 'POST',
                        data: {
                            id: partId,
                            field: field,
                            value: newValue
                        },
                        context: this, // Important! this = inputElement
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {

                            // If location or shelf_location, update datalist
                            if (field === 'location' && newValue) {
                                if (!allLocations.includes(newValue)) {
                                    allLocations.push(newValue);
                                    populateDatalist('locationList', allLocations);
                                }
                            }

                            if (field === 'shelf_location' && newValue) {
                                if (!allShelfLocations.includes(newValue)) {
                                    allShelfLocations.push(newValue);
                                    populateDatalist('shelf_locationList', allShelfLocations);
                                }
                            }


                            $span.text(newValue).removeClass('d-none');
                            $input.addClass('d-none');
                            alert(response.message);
                            // alert(`${field.replace('_', ' ')} updated successfully.`);
                        },
                        error: function () {
                            alert(`Failed to update ${field.replace('_', ' ')}.`);
                        }
                    });
                }

                $("body").on("click", ".remove", function () {
                    $(this).parents(".control-group").remove();
                });


                // on modal show
                $('#edit-modal').on('show.bs.modal', function () {
                    var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");

                    // get the data
                    var model_spec_id = el.data('item-id');

                    var part_desc = row.children(".description").text();
                    var note = row.children(".note").text();
                    var uom = row.children(".uom").text();
                    var msrp = row.children(".msrp").text();
                    var dealer_price = row.children(".dealer_price").text();
                    var supersed = row.children(".supersed").text();
                    var dcpartid = row.children(".dc_part_id").text();
                    var mfgpart = row.children(".mfg_part").text();


                    $("#modal_edit_superseded option[value=" + model_spec_id + "]").remove();
                    $('#modal_edit_superseded').val(supersed).trigger('change');

                    // fill the data in the input fields
                    $("#modal-input-desc").val(part_desc);
                    $("#modal-input-note").val(note);
                    $("#modal-input-uom").val(uom);
                    $("#modal-input-msrp").val(msrp);
                    $("#modal-input-dealer_price").val(dealer_price);
                    $("#modal-input-spec-id").val(model_spec_id);
                    $("#modal-input-partid").val(model_spec_id);
                    $("#modal-input-dcpartid").val(dcpartid);
                    $("#modal-input-mfgpart").val(mfgpart);

                    $.ajax({
                        url: "{{url('PartsModelSpecs/GetModelsAttachmentCategory')}}",
                        type: "POST",
                        data: {

                            model_spec_id: model_spec_id,
                            is_child: 'N',
                            _token: '{{csrf_token()}}',
                        },
                        success: function (res) {

                            let tableBodyHtml = '<thead class="thead-dark table-bordered"><tr><th></th><th>ID</th><th>Created By</th><th>Date</th><th>Name</th></tr></thead>';
                            let tbody = '';
                            let i = 1;

                            $.each(res.optionimages, function (k, v) {
                                tbody += `
            <tr class="data-row" id="tr_${i}">
                <td>
                    <a title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this),${v.id},${i})" id="attachment-delete">
                        <i class="fas fa-trash" style="color: #d52a1a"></i>
                    </a>
                </td>
                <td class="c">${i}</td>
                <td style="display: none;" class="result_id">${v.id}</td>
                <td class="created_by">${v.created_by}</td>
                <td class="created_from">${v.created_at}</td>
                <td class="image_name">
                    <a id="show-attachment-modelsspecs" data-item-id="${v.id}" title="${v.filename}" style="margin: 0 auto;display: inline;cursor:pointer">
                        ${v.filename}
                    </a>
                </td>
<td style="display: none;" class="imagefinalname">${v.image_url}</td>
            </tr>
        `;
                                i++;
                            });

                            $('#attachment-table').html(tableBodyHtml + '<tbody>' + tbody + '</tbody>');

                            // Refresh grid view from new table data
                            renderGridFromTable();
                        }
                    });


                });

                $('#edit-submit').on('click', function (event) {

                    var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");

                    // get the data
                    var model_spec_id = el.data('item-id');

                    event.preventDefault();
                    var data = new FormData(document.getElementById("modelformoptions"));
                    $.ajax({
                        url: "{{url('PartsModelSpecs/edit')}}",
                        type: "POST",
                        data: data,
                        enctype: 'multipart/form-data',
                        processData: false,  // tell jQuery not to process the data
                        contentType: false,   // tell jQuery not to set contentType
                        dataType: "json",
                        success: function (res) {
                            alert('Model Specifications Edited');
                            $("#specs_" + model_spec_id).html(res);
                            event.preventDefault();
                        }
                    });
                });
                // on modal hide
                $('#edit-modal').on('hide.bs.modal', function () {
                    $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                    $("#modelformoptions").trigger("reset");
                })

                $('#show-image-modal').on('hide.bs.modal', function () {
                    $('.show-image-trigger-clicked').removeClass('show-image-trigger-clicked')
                    //  $("#modelformoptions").trigger("reset");
                    $('#attachment').html('');
                })


                $(document).on('click', "#delete-item", function () {
                    $(this).addClass('delete-item-trigger-clicked');
                    var dl = $(".delete-item-trigger-clicked");
                    var row = dl.closest(".data-row");
                    var model_spec_id = dl.data('item-id');
                    var desc = row.children(".description").text();
                    if (confirm("Are you sure you want to Delete Part Update Model Options ID: " + model_spec_id + '?')) {
                        $.ajax({
                            url: "{{url('PartsModelSpecs/delete-specs')}}",
                            type: "POST",
                            data: {
                                model_spec_id: model_spec_id,
                                desc: desc,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                alert('Part Specifications Deleted');
                                $('.delete-item-trigger-clicked').removeClass('delete-item-trigger-clicked')
                                $('#specs_' + model_spec_id).remove();
                                event.preventDefault();
                            }
                        });
                    }
                })


                $(document).on('click', "#show-image", function (e) {

                    $(this).addClass('show-image-trigger-clicked');
                    var dl = $(".show-image-trigger-clicked");
                    var row = dl.closest(".data-row");
                    var parts_id = dl.data('item-id');
                    console.log(parts_id);
                    $.ajax({
                        url: "{{url('product/GetImageProduct')}}",
                        type: "POST",
                        data: {
                            parts_id: parts_id,
                            _token: '{{csrf_token()}}',
                        },
                        success: function (res) {

                            //  alert(JSON.stringify(res))
                            //return false;
                            // console.log(res);
                            var options = {
                                'backdrop': 'static'
                            };
                            $("#download_attachment").attr("href", "/partfile/download/" + parts_id);
                            $('#attachment').html(res);
                            $('#show-image-modal').modal(options)

                        }
                    });
                    e.preventDefault();

                });


                $(document).on('click', "#add-item", function () {
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#add-new-modal').modal(options)
                })

                $('#add-submit').on('click', function (event) {
                    var partdesc = $('input[name="modal-input-desc-new"]').val();
                    var dcid = $('input[name="modal-input-dcid-new"]').val();
                    var mfgpart = $('input[name="modal-input-mfg-new"]').val();
                    var mfgcommnt = $('input[name="modal-input-mfg-comment-new"]').val();
                    var dealerprice = $('input[name="modal-input-dealer_price-new"]').val();
                    var retailprice = $('input[name="modal-input-retail_price-new"]').val();
                    var manufacturer_id = $('#parts option:selected').val();

                    var model_id = $('#models option:selected').val();
                    var year_id = $('#years option:selected').val();
                    var category_name = $('#models-options option:selected').text();
                    var category_id = $('#models-options option:selected').val();

                    var supersed = $('#modal_add_superseded option:selected').val();

                    $.ajax({
                        url: "{{url('PartsModelSpecs/add-specs')}}",
                        type: "POST",
                        data: {
                            partdesc: partdesc,
                            dcid: dcid,
                            mfgpart: mfgpart,
                            mfgcommnt: mfgcommnt,
                            dealerprice: dealerprice,
                            retailprice: retailprice,
                            manufacturer_id: manufacturer_id,
                            year_id: year_id,
                            model_id: model_id,
                            category_id: category_id,
                            category_name: category_name,
                            supersed: supersed,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {
                            alert('Parts  Added');
                            location.reload(true);
                            $("#form").trigger("reset");
                            // $("#add-form").reset();
                            $('#part_description').append(res);
                            event.preventDefault();
                        }
                    });
                })

                $(document).on('click', '#show-attachment-modelsspecs', function () {


                    //console.log($(this).data('itemId'));
                    var model_attachment_id = $(this).data('itemId');
                    $.ajax({
                        url: "{{url('partsmodels/GetAttachmentsImages')}}",
                        type: "POST",
                        data: {
                            model_attachment_id: model_attachment_id,
                            is_child: 'N',
                            _token: '{{csrf_token()}}',
                        },
                        success: function (res) {

                            window.open(res, '_blank');
                        }
                    });
                });


                $(document).on('click', "#existing-item", function () {

                    $(this).addClass('existing-item-trigger-clicked');
                    var options = {
                        'backdrop': 'static'
                    };

                    $('#add-existing-item').modal(options)
                })

                $('#add-existing-item').on('show.bs.modal', function () {
                    var el = $(".existing-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");
                    var manufacturer_id = $('#parts option:selected').val();

                    var manufacturer_text = $('#parts option:selected').text();


                    $("#modalyears").html('');
                    $("#modalmodels").html('');
                    $("#modalmodels-options").html('');
                    $.ajax({
                        url: '/parts/fetch-part-years',
                        type: 'POST',
                        data: {
                            manufacturer_id: manufacturer_id,
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {


                            $('#modalyears').html('<option value="">Select Year</option>');
                            $.each(result, function (key, value) {
                                $("#modalyears").append('<option value="' + value
                                    .id + '">' + value.year + '</option>');
                            });
                        }
                    });
                    // get the data
                    var part_spec_id = el.data('item-id');
                    $("#partspecsid").val(part_spec_id);
                    $("#modalparts").val(manufacturer_text);

                });

                $('#existing-submit').on('click', function (event) {

                    event.preventDefault();
                    var partid = $('#partspecsid').val();

                    var manufacturer_id = $('#parts option:selected').val();


                    var model_id = $('#modalmodels option:selected').val();
                    var year_id = $('#modalyears option:selected').val();
                    var cat_id = $('#modalmodels-options option:selected').val();

                    if (manufacturer_id === "") {
                        alert("Please Select Manufacturer");
                        return false;
                    }

                    $.ajax({
                        url: "{{url('PartsModelSpecs/existing-specs')}}",
                        type: "POST",
                        data: {
                            partid: partid,
                            manufacturer_id: manufacturer_id,
                            year_id: year_id,
                            cat_id: cat_id,
                            model_id: model_id,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            if (res == 1) {
                                alert("Added");
                            }
                            if (res == 0) {
                                alert("Already Added");
                            }
                            event.preventDefault();
                        }
                    });
                })

            });

            $('#add-existing-item').on('hide.bs.modal', function () {
                $('.existing-item-trigger-clicked').removeClass('existing-item-trigger-clicked')

            });


            $('#modalyears').on('change', function () {
                var year_id = this.value;
                var manufacture_id = $('#parts option:selected').val();

                $("#modalmodels").html('');
                $("#modalmodels-options").html('');
                $.ajax({
                    url: "{{url('/parts/fetch-models-parts')}}",
                    type: "POST",
                    data: {
                        year_id: year_id,
                        manufacture_id: manufacture_id,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (res) {
                        $('#modalmodels').html('<option value="">Select Model</option>');
                        $.each(res, function (key, value) {
                            $("#modalmodels").append('<option value="' + value
                                .id + '">' + value.name + '</option>');
                        });

                        $("#modalparts").prop("disabled", true);

                    }
                });
            });

            $('#modalmodels').on('change', function () {

                var model_id = this.value;

                var year_id = $('#modalyears option:selected').val();
                var manufacture_id = $('#parts option:selected').val();

                if (model_id != "") {
                    $.ajax({
                        url: "{{url('/product/fetch-models-parts-catalog')}}",
                        type: "POST",
                        data: {
                            year_id: year_id,
                            manufacture_id: manufacture_id,
                            model_id: model_id,
                            _token: '{{csrf_token()}}'
                        },
                        dataType: 'json',
                        success: function (res) {
                            $('#modalmodels-options').html('<option value="">Select Model Category</option>');
                            //  $('#models-options').append('<option value="newmodeloptions">Add New</option>');
                            $.each(res.modelsoptions, function (key, value) {
                                $("#modalmodels-options").append('<option value="' + value
                                    .id + '">' + value.category + '</option>');
                            });
                            $("#modalyears").prop("disabled", true);
                        }
                    });
                }
            });

            $('#modalmodels-options').on('change', function () {

                $("#modalmodels").prop("disabled", true);
            });

            /*function validateFileType(){
                var fileName = document.getElementById("file").value;
                var idxDot = fileName.lastIndexOf(".") + 1;
                var extFile = fileName.substr(idxDot, fileName.length).toLowerCase();
                if (extFile=="jpg" || extFile=="jpeg" || extFile=="png"){
                    //TO DO
                }else{
                    alert("Only jpg/jpeg and png files are allowed!");
                    return false;
                }
            }*/

            function deleteAttachmentRow(_this, options, count) {

                var conf = confirm("Are you sure you want to Delete Image: " + count + '?');

                if (conf == true) {

                    var row = $(_this).closest(".data-row");


                    var attachment_id = row.children(".result_id").text();


                    $(_this).closest('tr').remove();


                    $.ajax({
                        url: '/parts/delete-attachmentimage',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'attachment_id': options,
                            'is_child': 'N',
                        },
                        success: function (result) {

                        }
                    });

                }
            }
        </script>
    @endpush

    <!-- Attachment Modal -->
    <div class="modal fade" id="add-new-modal" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Add New Parts</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="add-form" class="form-horizontal" method="POST" action="">
                    <div class="modal-body" id="attachment-body-content">

                        <div class="card text-white bg-dark mb-0">
                            <div class="card-body">
                                <!-- desc -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-desc-new">Part Description:</label>
                                    <input type="text" name="modal-input-desc-new" class="form-control"
                                           id="modal-input-desc-new" required>
                                </div>
                                <!-- /desc -->
                                <!-- MFG -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-dcid-new">DC Part ID #:</label>
                                    <input type="text" name="modal-input-dcid-new" class="form-control"
                                           id="modal-input-dcid">
                                </div>
                                <!-- /MFG -->
                                <!-- MFG -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-mfg-new">Mfg Part #:</label>
                                    <input type="text" name="modal-input-mfg-new" class="form-control"
                                           id="modal-input-mfg">
                                </div>
                                <!-- /MFG -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-mfg-comment-new">Mfg Comment</label>
                                    <input type="text" name="modal-input-mfg-comment-new" class="form-control"
                                           id="modal-input-mfg-comment-new" required>
                                </div>

                                <!-- dealer_price -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-dealer_price-new">Dealer
                                        Price</label>
                                    <input type="number" name="modal-input-dealer_price-new" class="form-control"
                                           id="modal-input-dealer_price-new" required>
                                </div>
                                <!-- /dealer_price -->
                                <!-- retail_price -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-retail_price-new">Retail
                                        Price</label>
                                    <input type="number" name="modal-input-retail_price-new" class="form-control"
                                           id="modal-input-retail_price-new" required>
                                </div>
                                <!-- /retail_price -->
                                <!-- part_number -->

                                <div class="form-group">
                                    <label class="col-form-label"
                                           for="modal-input-id">Superseded:</label>
                                    <select id="modal_add_superseded" class="form-control"
                                            name="modal_add_superseded"
                                            required>
                                        <option value="0">Select Superseded</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn green-btn" id="add-submit" data-dismiss="modal">Submit
                        </button>
                        <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                    </div>

                </form>
            </div>


        </div>
    </div>
    <!-- /Attachment Modal -->


    <!-- Attachment Modal -->
    <div class="modal fade" id="add-existing-item" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Parts Mapout</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="add-form" class="form-horizontal" method="POST" action="">
                    <div class="modal-body" id="attachment-body-content">

                        <div class="card text-white bg-dark mb-0">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="parts">Manufacturer</label><br/>
                                    <input type="text" class="form-control" value="" id="modalparts" disabled>
                                    {{--  <select id="modalparts" class="form-control" name="modalparts" required>
                                          <option value="">Select Manufacturer</option>
                                          @foreach ($data as $key => $catalog)
                                              <option value="{{$catalog->id}}" name="{{$catalog->id}}">{{$catalog->name}}</option>
                                          @endforeach
                                      </select>--}}
                                </div>

                                <div class="form-group">
                                    <label for="years">Years</label>
                                    <select id="modalyears" class="form-control" name="modalyears" required>
                                        <option value="">Select Year</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="models">Model</label>
                                    <select id="modalmodels" class="form-control" name="modalmodels" required>
                                        <option value="">Select Model</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="models-options">Model Category</label>
                                    <select id="modalmodels-options" class="form-control">
                                        <option value="">Select Category</option>
                                    </select>
                                </div>
                            </div>
                            <input type="hidden" id="partspecsid" name="partspecsid">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn green-btn" id="existing-submit" data-dismiss="modal">Submit
                        </button>
                        <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                    </div>

                </form>
            </div>


        </div>
    </div>
    <!-- /Attachment Modal -->
@endsection
