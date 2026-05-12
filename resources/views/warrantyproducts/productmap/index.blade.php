@extends('layouts.app')
@section('title', ($orgsettings->warranty ?? 'Warranty').' Claim Dashboard')

@section('content')
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card-header" style="background: #232f3e !important;">Warranty Product Map

            <span class="float-right">

                <button class="btn green-btn" data-toggle="modal" data-target="#createModal">+ Add New</button>

                </span>
        </div>

        <div class="card-body">
       {{-- <!-- Add New button -->
        <div class="mb-3">
            <button class="btn btn-primary" data-toggle="modal" data-target="#createModal">+ Add New</button>
        </div>--}}

        <!-- Table -->
        <div class="table-responsive">
            <table id="editable" class="table table-bordered table-striped">
                <thead class="thead-dark">
                <tr>
                    <th>Actions</th>
                    <th>#</th>
                    <th>Parent</th>
                    <th>Product Name</th>
                    <th>Products (comma separated)</th>
                    <th>Created</th>

                </tr>
                </thead>
                <tbody>
                @forelse($maps as $map)
                    <tr>
                        <td>
                            <i class="fas fa-edit editBtn"
                               data-id="{{ $map->id }}"
                               data-boat_id="{{ $map->boat_id }}"
                               data-parent_boat_id="{{ $map->parent_boat_id }}"
                               data-product="{{ htmlspecialchars($map->product, ENT_QUOTES, 'UTF-8') }}"
                               data-toggle="modal" data-target="#editModal">
                            </i>


                            <form action="{{ route('warrantyproducts.destroy', $map->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this mapping?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm"> <i class="fas fa-trash" style="color: #d52a1a;"></i></button>
                            </form>
                        </td>
                        <td>{{ $map->id }}</td>
                        <td>{{ $map->parentBoat ? $map->parentBoat->name : '—' }}</td>

                        <td>{{ $map->boat ? $map->boat->name : '—' }}</td>
                        <td style="white-space:pre-wrap;">{{ $map->product }}</td>
                        <td>{{ $map->created_at->format('Y-m-d H:i') }}</td>

                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">No mappings found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        </div>
    </div>

    <!-- Create Modal -->
    <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form action="{{ route('warrantyproducts.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Product Mapping</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="form-group">
                            <label for="parent_boat_id">Parent Boat</label>
                            <select name="parent_boat_id" id="parent_boat_id" class="form-control" required>
                                <option value="">-- Select Parent Boat --</option>
                                @foreach($boats as $boat)
                                    <option value="{{ $boat->id }}">{{ $boat->name }}</option>
                                @endforeach
                            </select>
                            @error('parent_boat_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group">
                            <label for="boat_id">Select Product</label>
                            <select name="boat_id" id="boat_id" class="form-control" required>
                                <option value="">-- Select Product --</option>
                                @foreach($boats as $boat)
                                    <option value="{{ $boat->id }}">{{ $boat->name }}</option>
                                @endforeach
                            </select>
                            @error('boat_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group">
                            <label for="product">Products (comma separated)</label>
                            <textarea name="product" id="product" class="form-control" rows="3" placeholder="Product1, Product2, Product3" required></textarea>
                            @error('product') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form id="editForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Product Mapping</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <input type="hidden" id="edit_id">

                        <div class="form-group">
                            <label for="edit_parent_boat_id">Parent Boat</label>
                            <select name="parent_boat_id" id="edit_parent_boat_id" class="form-control" required>
                                <option value="">-- Select Parent Boat --</option>
                                @foreach($boats as $boat)
                                    <option value="{{ $boat->id }}">{{ $boat->name }}</option>
                                @endforeach
                            </select>
                        </div>


                        <div class="form-group">
                            <label for="edit_boat_id">Select Product</label>
                            <select name="boat_id" id="edit_boat_id" class="form-control" required>
                                <option value="">-- Select Boat --</option>
                                @foreach($boats as $boat)
                                    <option value="{{ $boat->id }}">{{ $boat->name }}</option>
                                @endforeach
                            </select>
                            @error('boat_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group">
                            <label for="edit_product">Products (comma separated)</label>
                            <textarea name="product" id="edit_product" class="form-control" rows="3" required></textarea>
                            @error('product') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    @push('scripts')


        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>

        <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>


        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script>
            jQuery(function ($) {
                // Edit button click - populate modal directly
                $('.editBtn').on('click', function () {
                    var id = $(this).data('id');
                    var boatId = $(this).data('boat_id');
                    var parentBoatId = $(this).data('parent_boat_id');
                    var product = $(this).data('product');

                    // Set form action dynamically
                    var action = "{{ url('/warrantyproducts') }}/" + id;
                    $('#editForm').attr('action', action);

                    // Set dropdown values properly for Select2
                    $('#edit_parent_boat_id').val(parentBoatId).trigger('change');
                    $('#edit_boat_id').val(boatId).trigger('change');

                    // Populate the product text area
                    $('#edit_product').val(product);

                    // Show modal
                    $('#editModal').modal('show');
                });


                // Clear form on close (optional)
                $('#createModal').on('hidden.bs.modal', function () {
                    $(this).find('form')[0].reset();
                });

                $('#editable').DataTable({
                    "paging": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "columnDefs": [
                        { "orderable": false, "targets": 2 } // Actions column not sortable
                    ],
                    responsive: true
                });
            });

            $('#boat_id').select2({
                dropdownParent: $('#createModal')
            });

            $('#edit_boat_id').select2({
                dropdownParent: $('#editModal')
            });

            $('#parent_boat_id').select2({
                dropdownParent: $('#createModal')
            });

            $('#edit_parent_boat_id').select2({
                dropdownParent: $('#editModal')
            });



        </script>
    @endpush
@endsection

