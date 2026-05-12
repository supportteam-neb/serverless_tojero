

    <div class="">

        <?php if ($warranty->status == "New (HOLD)" || $warranty->status == "Info Required"){ ?>


        <button class="btn green-btn back_button" href="#"
                id="add_new_labor">Add Labor
        </button>
        <?php } ?>
        <div class="modal fade" id="add_labors" tabindex="-1" role="dialog"
             aria-labelledby="add_labors-label"
             aria-hidden="true">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content" style="width: 600px;">
                    <div class="modal-header">
                        <h5 class="modal-title" id="add_labors-label">Labor Item - New Labor
                            Item</h5>
                        <button type="button" class="close" data-dismiss="modal"
                                aria-label="Close"><span
                                aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="attachment-body-content">
                        <div class="card text-white bg-dark mb-0">
                            <div class="form-group">
                                <label class="col-form-label"
                                       for="modal-input-id">Group:</label>
                                <select id="modal_group" class="form-control" name="modal_group"
                                        required>
                                    <option value="">Select Group</option>
                                    <option value="all">All Items</option>
                                    @foreach ($laboroptions as $data)
                                        <option value="{{$data->id}}">
                                            {{$data->group}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-id">Labor
                                    Item:</label>

                                <select id="modal_labor_item" class="form-control"
                                        name="modal_labor_item"
                                        required>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="col-form-label"
                                       for="modal-input-id">Comment:</label>
                                <textarea class="form-control rounded-0" name="labor-comment"
                                          id="labor-comment" rows="10"></textarea>
                            </div>

                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-id">Hourly
                                    Rate:</label>

                                <input type="text" name="modal_hour_rate" class="form-control"
                                       id="modal_hour_rate" disabled readonly
                                       value="{{$hourrate}}">
                                {{--<select id="modal_hour_rate" class="form-control"
                                        name="modal_hour_rate"
                                        readonly="">
                                    <option value="">Enter or Select an Hourly Rate</option>
                                    <option value="1">None</option>
                                    <option value="2">$95.00 - Default Rate</option>
                                </select>--}}
                            </div>

                            <div class="form-group">
                                <label class="col-form-label"
                                       for="modal-input-id">Hours:</label>
                                <input type="text" name="modal_labor_hours" class="form-control"
                                       id="modal_labor_hours" disabled readonly>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label" disabled for="modal-input-id">Flat
                                    Fee:</label>
                                <input type="text" name="modal_labor_flatfee"
                                       class="form-control"
                                       id="modal_labor_flatfee" disabled>
                            </div>


                            <div class=" modal-footer">
                                <button type="button" class="btn green-btn" id="labor-submit"
                                        data-dismiss="modal">
                                    Submit
                                </button>
                                <button type="button" class="btn red-btn"
                                        data-dismiss="modal">Close
                                </button>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="add_custom_labor" tabindex="-1" role="dialog"
             aria-labelledby="add_custom_labor-label" aria-hidden="true">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content" style="width: 600px;">
                    <div class="modal-header">
                        <h5 class="modal-title" id="add_custom_labor-label">Add Custom
                            Labor</h5>
                        <button type="button" class="close" data-dismiss="modal"
                                aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body bg-dark text-white">

                        <div class="form-group">
                            <label for="custom_labor_name">Labor Name:</label>
                            <input type="text" id="custom_labor_name" class="form-control"
                                   placeholder="Enter Labor Name" required>
                        </div>

                        <div class="form-group">
                            <label for="custom_labor_comment">Comment:</label>
                            <textarea id="custom_labor_comment" class="form-control"
                                      rows="5"
                                      placeholder="Enter Comment (optional)"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="custom_labor_rate">Hourly Rate:</label>
                            <input type="text" id="custom_labor_rate" class="form-control"
                                   value="{{$hourrate}}" placeholder="Enter Rate">
                        </div>

                        <div class="form-group">
                            <label for="custom_labor_hours">Hours:</label>
                            <input type="text" id="custom_labor_hours" class="form-control"
                                   placeholder="Enter Hours">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn green-btn"
                                id="custom_labor_submit">Submit
                        </button>
                        <button type="button" class="btn red-btn" data-dismiss="modal">
                            Close
                        </button>
                    </div>
                    <input type="hidden" id="custom_labor_id">
                </div>
            </div>
        </div>


        <div class="modal fade" id="edit_labors" tabindex="-1" role="dialog"
             aria-labelledby="edit_labors-label"
             aria-hidden="true">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content" style="width: 600px;">
                    <div class="modal-header">
                        <h5 class="modal-title" id="add_labors-label">Labor Item - Edit Labor
                            Item</h5>
                        <button type="button" class="close" data-dismiss="modal"
                                aria-label="Close"><span
                                aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="attachment-body-content">
                        <div class="card text-white bg-dark mb-0">
                            <div class="form-group">
                                <label class="col-form-label"
                                       for="modal-input-id">Group:</label>
                                <select id="modal_edit_group" class="form-control"
                                        name="modal_edit_group"
                                        required>
                                    <option value="">Select Group</option>
                                    <option value="all">All Items</option>
                                    @foreach ($laboroptions as $data)
                                        <option value="{{$data->id}}">
                                            {{$data->group}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-id">Labor
                                    Item:</label>

                                <select id="modal_edit_labor_item" class="form-control"
                                        name="modal_edit_labor_item"
                                        required>

                                </select>
                            </div>

                            <div class="form-group">
                                <label class="col-form-label"
                                       for="modal-input-id">Comment:</label>
                                <textarea class="form-control rounded-0"
                                          name="labor-edit-comment"
                                          id="labor-edit-comment" rows="10"></textarea>
                            </div>

                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-id">Hourly
                                    Rate:</label>

                                <input type="text" name="modal_edit_hour_rate"
                                       class="form-control"
                                       id="modal_edit_hour_rate" disabled readonly
                                       value="{{$hourrate}}">
                            </div>

                            <div class="form-group">
                                <label class="col-form-label"
                                       for="modal-input-id">Hours:</label>
                                <input type="text" name="modal_edit_labor_hours"
                                       class="form-control"
                                       id="modal_edit_labor_hours" disabled readonly>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-id">Flat
                                    Fee:</label>
                                <input disabled type="text" name="modal_edit_labor_flatfee"
                                       class="form-control"
                                       id="modal_edit_labor_flatfee" disabled readonly>
                            </div>

                            <input type="hidden" name="modal_counter_id"
                                   class="form-control"
                                   id="modal_counter_id">
                            <div class=" modal-footer">
                                <button type="button" class="btn green-btn" id="labor-edit"
                                        data-dismiss="modal">
                                    Submit
                                </button>
                                <button type="button" class="btn red-btn"
                                        data-dismiss="modal">Close
                                </button>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
        <table class="table table-on-create" id="labor-table" style="margin-top: 30px;">
            <thead class="thead-dark table-bordered">
            <tr class="">
                <th></th>
                <th>ID</th>
                {{--<th>Created By</th>--}}
                <th>Group</th>
                <th>Labor Item</th>
                <th>Comment</th>
                <th>Hours</th>
                <th>Rate</th>
                <th>Total</th>

            </tr>
            </thead>

            <?php $count = 1; ?>
            @foreach($allLabors as  $value => $option)

                    <?php
                    if ($option->type == 'custom') {
                        $labor_total = (float)$option->laborhours * (float)$option->hourrate;
                        $group = 'Custom';
                        $labor_item = 'Custom';
                        $rate = $option->hourrate;
                    } else {
                        $labor_total = $option->flatfee != "" ? $option->flatfee : $option->sub_total;
                        $group = $option->group;
                        $labor_item = $option->labor_item;
                        $rate = $hourrate;
                    }
                    ?>

                <tr class="data-row {{ $option->type == 'custom' ? 'custom-labor-row' : '' }}"
                    id="tr_{{$count}}">
                        <?php //dd($data); ?>
                    <td> <?php if ($warranty->status == "New (HOLD)" || $warranty->status == "Info Required"){ ?>

                        @if($option->type == 'custom')
                            <!-- Custom Labor -->
                            <a class="edit-custom-labor" href="javascript:;"
                               data-type="custom" data-item-id="{{ $option->id }}" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a title="Delete" href="javascript:;" data-type="custom"
                               onclick="return deleteLaborRowCustom($(this), {{ $option->id }}, {{ $count }})">
                                <i class="fas fa-trash" style="color:#d52a1a"></i>
                            </a>
                        @else
                            <!-- Normal Labor -->
                            <a id="edit-labor" href="javascript:;"
                               data-type="normal" data-item-id="{{ $option->id }}" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a title="Delete" href="javascript:;" data-type="normal"
                               onclick="return deleteLaborRow($(this), {{ $option->id }}, {{ $count }})">
                                <i class="fas fa-trash" style="color:#d52a1a"></i>
                            </a>
                        @endif


                        <?php } ?>


                    </td>
                    <td class="c">{{ $count }}</td>
                    <td style="display: none;" class="result_id">{{ $option->id}}</td>
                    {{-- <td class="created_by">{{$option->name}}</td>--}}

                    <td class="group">{{$option->group}}</td>
                    <td class="labor_item">{{$option->labor_item}}</td>
                    <td class="labor_comments">{{$option->comments}}</td>
                    <td class="labor_hours">{{$option->laborhours}}</td>
                    <td class="labor_rate"><span class="text-right">${{$hourrate}}</span></td>
                    <td class="labor_total" id="labor_total"><span
                            class="text-right">${{ number_format((float)$labor_total, 2, '.', ',')}}</span>
                    </td>
                    <td class="flat_fee" style="display: none;">{{$option->flatfee}}</td>
                    <td class="labor_groupid" style="display: none;">{{$option->groupid}}</td>
                    <td class="labor_laboritemid"
                        style="display: none;">{{$option->laboritemid}}</td>
                    <td class="warranty_id" style="display: none;">{{$option->warranty_id}}</td>
                    <td class="user_id" style="display: none;">{{$option->user_id}}</td>


                        <?php $count++; ?>
                </tr>
            @endforeach
        </table>
        </div>

    </div>

    <script>

        $(document).ready(function () {
            $("#modal_labor_item").select2({

                dropdownParent: $('#add_labors')
            });

            $("#modal_edit_labor_item").select2({

                dropdownParent: $('#edit_labors')
            });

            $('#modal_edit_labor_item').on('select2:select', function (e) {
                var data = e.params.data;
                //console.log(data.id);
                let labor_item_id = data.id;
                $("#modal_labor_hours").val('');

                $("#modal_edit_labor_hours").val('');
                $.ajax({
                    url: '/warrantyapi/fetch-labor-hours',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        labor_item_id: labor_item_id,
                    },
                    success: function (result) {
                        //console.log(result);
                        let hours = result.hours;
                        let flatfee = result.flatfee;

                        if (hours != "") {
                            $('#modal_edit_labor_hours').val(hours);
                        }
                        if (flatfee != "") {
                            //  $('#modal_edit_labor_hours').val('');
                            $('#modal_edit_labor_flatfee').val(flatfee);

                        }
                    }
                });
            });

            $('#modal_labor_item').on('select2:select', function (e) {
                var data = e.params.data;
                //console.log(data.id);
                let labor_item_id = data.id;
                $("#modal_labor_hours").val('');
                $.ajax({
                    url: '/warrantyapi/fetch-labor-hours',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        labor_item_id: labor_item_id,
                    },
                    success: function (result) {
                        //console.log(result);
                        let hours = result.hours;
                        let flatfee = result.flatfee;

                        if (hours != "") {
                            $('#modal_labor_hours').val(hours);
                        }
                        if (flatfee != "") {
                            //$('#modal_labor_hours').val('');
                            $('#modal_labor_flatfee').val(flatfee);

                        }
                    }
                });
            });

            function deleteLaborRow(_this, option, count) {

                var conf = confirm("Are you sure you want to Delete Labor ID: " + count + '?');

                if (conf == true) {


                    let existing_total = $('#total_labor').text().replace(/[$,]/g, '');
                    let total_claim = $('#total_claim').text().replace(/[$,]/g, '');

                    var row = $(_this).closest(".data-row");
                    var quantity = row.children(".qty").text();

                    var labor_id = row.children(".result_id").text();

                    var warranty_id = {{$warranty->id}};

                    var price = row.children(".labor_total").text().replace(/[$,]/g, '');


                    var final_toal = existing_total - price;
                    var final_total_claim = total_claim - price;
                    if (final_toal < 0) {
                        $('#total_labor').text(0);
                    } else {
                        /*  $('#total_labor').text(('$' + final_toal.toFixed(2)));
                          $('#total_claim').text(('$' + final_total_claim.toFixed(2)));*/

                        $('#total_claim').text(formatNumber(final_total_claim));
                        $('#total_labor').text(formatNumber(final_toal));
                    }


                    $(_this).closest('tr').remove();

                    let rowCount = $('#labor-table tr').length;
                    if (rowCount > 1) {
                        $('#btn-show').css('display', 'block');
                    } else {
                        $('#btn-show').css('display', 'none');
                    }

                    var total_labor = $('#total_labor').text().replace(/[$,]/g, '');
                    var total_parts = $('#total_parts').text().replace(/[$,]/g, '');
                    var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');

                    $.ajax({
                        url: '/warrantyapi/delete-labor',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'labor_id': labor_id,
                            'warranty_id': warranty_id,
                            'hourrate': {{$hourrate}},
                            total_labor: total_labor,
                            total_parts: total_parts,
                            total_shipping: total_shipping,

                        },
                        success: function (result) {

                            let partscount = $('#laborcount').text().replace('(', '');

                            partscount = partscount.replace(')', '');


                            let partsc = parseInt(partscount) - parseInt(1);

                            $('#laborcount').text('(' + partsc + ')');
                        }
                    });

                }
            }

            function deleteLaborRowCustom(el, id, counter) {
                const row = el.closest('tr');

                // Check if it's a custom labor row
                const isCustom = row.hasClass('custom-labor-row');

                if (!confirm('Are you sure you want to delete this labor item?')) {
                    return false;
                }

                if (isCustom) {
                    // Get current totals
                    let existing_total = $('#total_labor').text().replace(/[$,]/g, '');
                    let total_claim = $('#total_claim').text().replace(/[$,]/g, '');

                    // Get price from row
                    let price = row.find('.labor_total').text().replace(/[$,]/g, '');

                    // Custom labor delete via AJAX
                    $.ajax({
                        url: '/warranty/custom-labor/delete/' + id,
                        type: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (res) {
                            if (res.success) {
                                // Calculate updated totals
                                let final_total = existing_total - price;
                                let final_total_claim = total_claim - price;

                                if (final_total < 0) {
                                    $('#total_labor').text(0);
                                } else {
                                    $('#total_labor').text(formatNumber(final_total));
                                    $('#total_claim').text(formatNumber(final_total_claim));
                                }
                            } else {
                                alert('Failed to delete custom labor');
                            }
                        }
                    });
                } else {
                    // Normal labor delete via normal delete function
                    return deleteLaborRow(el, id, counter);
                }

                return false;
            }

            $(document).on('click', "#edit-labor", function () {

                $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#edit_labors').modal(options);
            });


            $(document).on('click', "#add_new_labor", function () {

                $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#add_labors').modal(options);
            });
            $('#add_labors').on('hide.bs.modal', function () {
                $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')

                $("#modal_group").val("");
                $("#modal_labor_item").empty();
                $("#modal_labor_item").val("");
                $("#labor-comment").val("");
                $("#modal_labor_hours").val("");
                $("#modal_labor_flatfee").val("");
            });

            $('#edit_labors').on('hide.bs.modal', function () {
                $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                $("#edit_labors").trigger("reset");

            });

            $('#edit_labors').on('show.bs.modal', function () {
                var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                var row = el.closest(".data-row");

                // get the data
                var labor_id = el.data('item-id');

                var modal_edit_group = row.children(".group").text();
                var labor_item = row.children(".labor_item").text();
                var labor_comments = row.children(".labor_comments").text();
                var labor_hours = row.children(".labor_hours").text();
                var flat_fee = row.children(".flat_fee").text();
                var labor_groupid = row.children(".labor_groupid").text();
                var labor_laboritemid = row.children(".labor_laboritemid").text();
                var warranty_id = row.children(".warranty_id").text();
                var user_id = row.children(".user_id").text();

                var labor_total = row.children(".labor_total").text();
                var counter_id = row.children(".c").text();


                if (labor_groupid) {
                    $.ajax({
                        url: '/warrantyapi/fetch-labor-items',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            group_name: labor_groupid,
                        },
                        success: function (result) {
                            // console.log(result);
                            $('#modal_edit_labor_item').html('<option value="">Select Labor Item description</option>');
                            $.each(result, function (key, value) {
                                $("#modal_edit_labor_item").append('<option value="' + value
                                    .id + '">' + value.labor_item + '</option>');
                            });

                            $("#modal_edit_labor_item").val(labor_laboritemid)
                        }
                    });
                }

                // fill the data in the input fields
                $("#modal_edit_group").val(labor_groupid);
                // $("#modal_edit_labor_item").val(labor_item);
                $("#labor-edit-comment").val(labor_comments);
                $("#modal_edit_labor_hours").val(labor_hours);
                $("#modal_edit_labor_flatfee").val(flat_fee);
                $("#modal_counter_id").val(counter_id);


                $('#labor-edit').on('click', function (e) {
                    e.preventDefault();
                    var groupid = $("#modal_edit_group option:selected").val();
                    var laboritemid = $("#modal_edit_labor_item option:selected").val();
                    var laborcomment = $("#labor-edit-comment").val();
                    var hourrate = $("#modal_edit_hour_rate").val();

                    var laborhours = $("#modal_edit_labor_hours").val();
                    var flatfee = $("#modal_edit_labor_flatfee").val();

                    var total_labor = $('#total_labor').text().replace(/[$,]/g, '');
                    var total_parts = $('#total_parts').text().replace(/[$,]/g, '');
                    var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');
                    var counter_id = $("#modal_counter_id").val();

                    if (groupid == "") {
                        alert('Please Select Group');
                        return false;
                    }
                    if (laboritemid == "") {
                        alert('Please Select Labor Item');
                        return false;
                    }

                    $.ajax({
                        url: '/warrantyapi/edit-labor-item',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'labor_id': labor_id,
                            'warranty_id': warranty_id,
                            'user_id': user_id,
                            'groupid': groupid,
                            'laboritemid': laboritemid,
                            'laborcomment': laborcomment,
                            'hourrate': hourrate,
                            'laborhours': laborhours,
                            'flatfee': flatfee,
                            total_labor: total_labor,
                            total_parts: total_parts,
                            total_shipping: total_shipping,

                        },
                        success: function (result) {

                            $('#labor-table #tr_' + counter_id).html('' +
                                '<td><a id="edit-labor" href="javascript:;" data-item-id="' + laboritemid + '" title="Edit"><i class="fas fa-edit"></i></a>' +
                                '<a title="Delete" href="javascript:;" onclick="return deleteLaborRow($(this),' + result.id + ',' + counter_id + ')" id="attachment-delete"> <i class="fas fa-trash" style="color: #d52a1a"></i> </a></td>' +
                                '<td class="c">' + counter_id + '</td>' +
                                '<td style="display: none;" class="result_id">' + labor_id + '</td>' +
                                /* '<td class="created_by">' + result.name + '</td>' +*/
                                '<td class="group">' + result.group + '</td>' +
                                '<td class="labor_item">' + result.labor_item + '</td>' +
                                '<td class="labor_comments">' + result.comments + '</td>' +
                                '<td class="labor_hours">' + result.laborhours + '</td>' +
                                '<td class="labor_rate"><span class="text-right">$' + result.hourrate + '</span></td>' +
                                '<td class="labor_total" id="labor_total"><span class="text-right">$' + result.flatfee + '</span></td>' +
                                '<td class="flat_fee" style="display: none;">' + result.flatfee + '</td>' +
                                '<td class="labor_groupid" style="display: none;">' + result.groupid + '</td>' +
                                '<td class="labor_laboritemid" style="display: none;">' + result.laboritemid + '</td>' +
                                '<td class="warranty_id" style="display: none;">' + result.warranty_id + '</td>' +
                                '<td class="user_id" style="display: none;">' + result.user_id + '</td>'
                            );

                            let price = "";

                            // if (result.flatfee) {
                            //
                            //     price = result.flatfee;
                            //     let final_price = parseFloat($('#total_labor').text().replace(/[$,]/g, '')) + parseFloat(price) - parseFloat(labor_total.replace(/[$,]/g, ''));
                            //
                            //     let final_total_price = parseFloat($('#total_claim').text().replace(/[$,]/g, '')) + parseFloat(price) - parseFloat(labor_total.replace(/[$,]/g, ''));
                            //     $('#labor_total').text('$' + final_price.toFixed(2));
                            //     $('#total_claim').text('$' + final_total_price.toFixed(2));
                            //
                            //
                            // } else {
                            //
                            //     price = result.sub_total;
                            //     let final_price = parseFloat($('#total_labor').text().replace(/[$,]/g, '')) + parseFloat(price) - parseFloat(labor_total.replace(/[$,]/g, ''));
                            //
                            //     let final_total_price = parseFloat($('#total_claim').text().replace(/[$,]/g, '')) + parseFloat(price) - parseFloat(labor_total.replace(/[$,]/g, ''));
                            //     $('#total_labor').text('$' + final_price.toFixed(2));
                            //     $('#total_claim').text('$' + final_total_price.toFixed(2));
                            //
                            // }

                            //location.reload();
                            //alert('Labor Item Edited');


                            event.preventDefault();

                        }
                    });

                });


            });

            $('#labor-submit').on('click', function () {

                var groupid = $("#modal_group option:selected").val();
                var laboritemid = $("#modal_labor_item option:selected").val();
                var laborcomment = $("#labor-comment").val();
                var hourrate = $("#modal_hour_rate").val();

                var laborhours = $("#modal_labor_hours").val();
                var flatfee = $("#modal_labor_flatfee").val();

                if (groupid == "") {
                    alert('Please Select Group');
                    return false;
                }
                if (laboritemid == "") {
                    alert('Please Select Labor Item');
                    return false;
                }

                var total_labor = $('#total_labor').text().replace(/[$,]/g, '');
                var total_parts = $('#total_parts').text().replace(/[$,]/g, '');
                var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');
                $.ajax({
                    url: '/warrantyapi/add-new-labor',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'warranty_id': {{$warranty->id}},
                        'user_id': {{$warranty->user_id}},
                        'groupid': groupid,
                        'laboritemid': laboritemid,
                        'laborcomment': laborcomment,
                        'hourrate': hourrate,
                        'laborhours': laborhours,
                        'flatfee': flatfee,
                        total_labor: total_labor,
                        total_parts: total_parts,
                        total_shipping: total_shipping,

                    },
                    success: function (result) {


                        let table_counter = 0;
                        let last_counter = $('#labor-table tr').last().attr('id');
                        if (typeof last_counter === "undefined") {
                            last_counter = "";
                        }
                        if (last_counter !== "") {
                            const myArray = last_counter.split("_");
                            let last = myArray[1];
                            table_counter = parseInt(last) + 1;
                        } else {
                            table_counter = parseInt(table_counter) + 1;
                        }


                        dteSplit = result.created_at.split("-");
                        yr = dteSplit[0]; //special yr format, take last 2 digits
                        month = dteSplit[1];
                        day = dteSplit[2];

                        finalDate = month + "/" + day + "/" + yr;

                        let price = "";


                        if (result.flatfee) {

                            price = result.flatfee;
                            let final_price = parseFloat($('#total_labor').text().replace(/[$,]/g, '')) + parseFloat(price);

                            let final_total_price = parseFloat($('#total_claim').text().replace(/[$,]/g, '')) + parseFloat(price);
                            /*   $('#total_labor').text('$' + final_price.toFixed(2));
                               $('#total_claim').text('$' + final_total_price.toFixed(2));*/

                            $('#total_claim').text(formatNumber(final_total_price));
                            $('#total_labor').text(formatNumber(final_price));

                        } else {

                            price = result.sub_total;
                            let final_price = parseFloat($('#total_labor').text().replace(/[$,]/g, '')) + parseFloat(price);

                            let final_total_price = parseFloat($('#total_claim').text().replace(/[$,]/g, '')) + parseFloat(price);
                            /*$('#total_labor').text('$' + final_price.toFixed(2));
                            $('#total_claim').text('$' + final_total_price.toFixed(2));*/

                            $('#total_claim').text(formatNumber(final_total_price));
                            $('#total_labor').text(formatNumber(final_price));

                        }

                        if (result.comments == null) {

                            result.comments = '';
                        }

                        let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                            '<td> <a id="edit-labor" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a>  &nbsp;' +
                            '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteLaborRow($(this),' + result.id + ',' + table_counter + ')" id="labor-delet" data-id=' + result.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                            '<td class="c">' + table_counter + '</td>' +
                            '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                            /*  '<td class="created_by">' + result.name + '</td>' +*/
                            '<td class="group">' + result.group + '</td>' +
                            '<td class="labor_item">' + result.labor_item + '</td>' +
                            '<td id="labor_comments" class="labor_comments" data-value="' + result + '">' + result.comments + '</td>' +
                            '<td class="labor_hours">' + result.laborhours + '</td>' +
                            '<td class="labor_rate" style="text-align: right">$' + result.hourrate + '</td>' +
                            '<td class="labor_total" style="text-align: right">$' + price + '</td>' +
                            '<td class="flat_fee" style="display: none;">' + result.flatfee + '</td>' +
                            '<td class="labor_groupid" style="display: none;">' + result.groupid + '</td>' +
                            '<td class="labor_laboritemid" style="display: none;">' + result.laboritemid + '</td>' +
                            '<td class="warranty_id" style="display: none;">' + result.warranty_id + '</td>' +
                            '<td class="user_id" style="display: none;">' + result.user_id + '</td>' +
                            '</tr>';

                        $("#modal_group").val("");
                        $("#modal_labor_item").val("");
                        $("#labor-comment").val("");
                        $("#modal_labor_hours").val("");
                        $("#modal_labor_flatfee").val("");

                        let partscount = $('#laborcount').text().replace('(', '');

                        partscount = partscount.replace(')', '');


                        if (partscount == "") {

                            partscount = 0;
                        }

                        let partsc = parseInt(partscount) + parseInt(1);

                        $('#laborcount').text('(' + partsc + ')');
                        $('#labor-table').append(html);

                    }
                });

            });


            //Get Labour Item
            $('#modal_group').on('change', function () {
                let groupname = this.value;
                let manufacture_id = '';
                if (groupname == "all") {
                    manufacture_id = {{$boat_manufacturer_id}};
                }
                $("#modal_labor_item").html('');
                $.ajax({
                    url: '/warrantyapi/fetch-labor-items',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        group_name: groupname,
                        manufacture_id, manufacture_id
                    },
                    success: function (result) {
                        // console.log(result);
                        $('#modal_labor_item').html('<option value="">Select Labor Item description</option>');
                        $.each(result, function (key, value) {
                            $("#modal_labor_item").append('<option value="' + value
                                .id + '">' + value.labor_item + '</option>');
                        });
                    }
                });
            });

            $('#modal_edit_group').on('change', function () {
                let groupname = this.value;
                let manufacture_id = '';
                if (groupname == "all") {
                    manufacture_id = {{$boat_manufacturer_id}};
                }
                $("#modal_edit_labor_item").html('');
                $.ajax({
                    url: '/warrantyapi/fetch-labor-items',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        group_name: groupname,
                        manufacture_id, manufacture_id
                    },
                    success: function (result) {
                        // console.log(result);
                        $('#modal_edit_labor_item').html('<option value="">Select Labor Item description</option>');
                        $.each(result, function (key, value) {
                            $("#modal_edit_labor_item").append('<option value="' + value
                                .id + '">' + value.labor_item + '</option>');
                        });
                    }
                });
            });

        });
    </script>
