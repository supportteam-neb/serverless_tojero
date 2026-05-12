@extends('layouts.app')
@section('title', 'List Form')
@section('content')

    <div class="container">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Forms
                    <span class="float-right">
                       <a
                            class="btn btn-primary green-btn" href="{{ route('form-builder.create') }}">New Form</a>
                </span>
                </div>
                <div class="card-body">

                    <table id="formsTable" class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>Actions</th>
                            <th>ID</th>
                            <th>Form Name</th>
                            <th>Default</th>

                        </tr>
                        </thead>
                        <tbody>
                        @php $shownForms = []; $i =1; @endphp
                        @foreach ($forms as $form)
                            @php
                                $isDefault = $form->form_name === 'default';
                                if (in_array($form->form_name, $shownForms)) continue;
                                $shownForms[] = $form->form_name;
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('form-builder.edit', $form->form_name) }}">   <i class='fas fa-edit'></i></a>&nbsp;&nbsp;
                                    @if (!$isDefault)
                                        <a class="rename-btn" data-id="{{ $form->id }}" data-name="{{ $form->form_name }}">
                                            <i class="fas fa-i-cursor" style="cursor: pointer;"></i>
                                        </a>&nbsp;&nbsp;
                                        <form action="{{ route('form-builder.destroy', $form->form_name) }}"
                                              method="POST"
                                              data-noshowspinner="true"
                                              style="display:inline-block;"
                                              onsubmit="return confirm('Delete this form?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background: none; border: none; padding: 0;" title="Delete">
                                                <i class="fas fa-trash" style="color: #d52a1a; cursor: pointer;"></i>
                                            </button>
                                        </form>


                                    @else
                                        &nbsp;&nbsp;  <button class="btn btn-sm btn-secondary" disabled>Protected</button>
                                    @endif
                                </td>
                                <td>{{ $i++ }}</td>
                                <td>{{ $form->form_name }}</td>
                                <td>
                                    @if ($isDefault)
                                        <span class="badge">Yes</span>
                                    @else
                                        <span class="badge">No</span>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                </div>
            </div></div></div>
    <!-- Rename Form Modal -->
    <div class="modal fade" id="renameModal" tabindex="-1" aria-labelledby="renameModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="renameFormModal" class="modal-content" method="post">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="renameModalLabel">Rename Form</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="original_form_name">
                    <div class="mb-3">
                        <label for="new_form_name" class="form-label">New Form Name</label>
                        <input type="text" class="form-control" id="new_form_name" required>
                    </div>
                    <div id="renameFeedback" class="text-danger"></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">Rename</button>
                </div>
            </form>
        </div>
    </div>

    @push('style')



        <link href='https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css' rel='stylesheet' type='text/css'>

        <style type="text/css">
            #advance_filter textarea{
                border: none !important;
            }
            .dataTables_wrapper.no-footer .dataTables_scrollBody {
                border-bottom: 1px solid #676a6c !important;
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

                /*background: steelblue;*/
                /*border-left: solid 1px steelblue !important;*/
                /*border-right: solid 1px steelblue !important;*/
                /*border-top-left-radius: 5px;*/
                /*border-top-right-radius: 5px;*/
                background: transparent !important;
                border-left: none !important;
                border-right: none !important;
                border-top-left-radius: 5px;
                border-top-right-radius: 5px;
            }

            /*th:first-child{*/
            /*    border-radius: 6px 6px 6px 0 !important;*/
            /*}*/
            /*th:last-child{*/
            /*    border-radius: 6px 6px 0 !important;*/
            /*}*/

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
            #parts_filter [type="search"] {
                outline-offset: -2px;
                -webkit-appearance: none;
                border: 2px solid #232f3e !important;
                box-shadow: 3px 3px 5px #ccc;
                border-radius: 5px;
            }
            #parts_filter label {
                color: #1a4d80;
            }
            #parts_filter:focus-visible {
                outline: none !important;
            }
            #parts_filter input:focus-visible {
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

                border-left: solid 1px #676a6c;
                border-right: solid 1px #676a6c;
                border-bottom: solid 1px #676a6c;
                border-radius: 8px 8px 8px 8px;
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
                border-bottom: 1px solid #111;
                border-radius: 0 0 8px 8px;
            }

            th, td {
                white-space: nowrap;
            }

            th.sorting_asc::after,
            th.sorting_desc::after {
                content: "" !important;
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
            table.dataTable thead th[data-is-resizable=true] {
                border-left: 1px solid transparent;
                border-right: 1px dashed #bfbfbf;
            }

            table.dataTable thead th.dt-colresizable-hover {
                cursor: col-resize;
                background-color: #eaeaea;
                border-left: 1px solid #bfbfbf;
            }

            table.dataTable thead th.dt-colresizable-bound-min,
            table.dataTable thead th.dt-colresizable-bound-max {
                opacity: 0.2;
                cursor: not-allowed !important;
            }

            .dataTables_scrollHead {
                position: sticky !important;
                top: 0px;
                /*z-index: 99;*/
                background-color: white;
                box-shadow: 0px 5px 5px 0px rgba(82, 63, 105, 0.08);
            }

            .overlay {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                right: 0;
                background: rgba(0, 0, 0, 0.7);
                transition: opacity 500ms;
                /*visibility: hidden;*/
                /*opacity: 0;*/
            }
            .popup {
                margin: 150px auto;
                padding: 20px;
                background: red;
                border-radius: 5px;
                width: 28%;
                height: 200px;
                position: relative;
            }
            .popup h2 {
                /*margin-top: 0;*/
                color: white;
                font-family: Tahoma, Arial, sans-serif;
            }
            .popup .close {
                position: absolute;
                top: 140px;
                left: 150px;
                transition: all 200ms;
                font-size: 30px;
                font-weight: bold;
                text-decoration: none;
                color: #ffffff;
            }
            .popup .close:hover {
                color: #06D85F;
            }
            #closecancel {
                left: 250px !important;
            }
            .popup .content {
                max-height: 30%;
                /*overflow: auto;*/
                color: white;
                text-decoration-color: red;
            }
            @media screen and (max-width: 700px) {
                .popup {
                    width: 100%;
                }
            }
            @media screen and (max-width: 450px) {
                #closecancel {
                    left: 178px !important;
                }
                .popup .close {
                    left: 100px;
                }
            }
        </style>

        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
    @endpush
    @push('scripts')
        <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>


        <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#formsTable').DataTable()

            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const renameButtons = document.querySelectorAll('.rename-btn');

                renameButtons.forEach(button => {
                    button.addEventListener('click', function () {
                        const formName = this.getAttribute('data-name');
                        document.getElementById('original_form_name').value = formName;
                        document.getElementById('new_form_name').value = formName;
                        document.getElementById('renameFeedback').textContent = '';
                        new bootstrap.Modal(document.getElementById('renameModal')).show();
                    });
                });

                document.getElementById('renameFormModal').addEventListener('submit', function (e) {
                    e.preventDefault();

                    const oldName = document.getElementById('original_form_name').value;
                    const newName = document.getElementById('new_form_name').value;
                    const token = document.querySelector('input[name="_token"]').value;

                    fetch(`/form-builder/rename/${oldName}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify({ new_form_name: newName })
                    })
                        .then(response => response.json())
                        .then(data => {
                            const feedback = document.getElementById('renameFeedback');

                            if (data.status === 'success') {
                                // Update the form name in the table
                                const nameCell = document.querySelector(`a[data-name="${oldName}"]`);
                                if (nameCell) {
                                    nameCell.setAttribute('data-name', newName);
                                    const row = nameCell.closest('tr');
                                    row.querySelector('td:nth-child(3)').textContent = newName;
                                }
location.reload();
                                new bootstrap.Modal(document.getElementById('renameModal')).hide();
                            } else {
                                feedback.textContent = data.message;
                            }
                        })
                        .catch(() => {
                            document.getElementById('renameFeedback').textContent = 'Something went wrong.';
                        });
                });
            });
        </script>

    @endpush

@endsection

