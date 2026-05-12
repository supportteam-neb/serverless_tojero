
    <div class="row">


        <?php if ($warranty->status == "New (HOLD)" || $warranty->status == "Info Required") { ?>
        <div class="col-sm-3">
            <div class="form-group" id="part-select">
                <strong>Part</strong>
                <select id="part" class="form-control" name="part" required>
                    <option value="" disabled selected value>Select Part</option>
                    {{-- @foreach ($parts as $key => $part)
                         <option value="{{$part->id}}" name="">
                             {{$part->mfg_part.' - '.$part->part_description.' ('.$part->uom.')'}}
                         </option>
                     @endforeach--}}
                </select>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group">
                <label class="qty" style="display: block;"><strong>Qty Ship</strong></label>
                <input type="number" class="form-control qty" id="qty" value="1"
                       style="display: block;">
            </div>
        </div>
        <div class="col-sm-3">
            <label class="qty" style="display: block;"><strong>Do Not Ship</strong></label>
            <input type="checkbox" class="btn btn-primary" id="do-not-ship" value="1">
            </input>
        </div>
        <div class="col-sm-3">
            <button type="button" class="btn green-btn" id="update-form"
                    data-add-id="{{ $part_manufacturer_id }}"
                    style="position:relative;float:left;right: 0px !important;">Add Parts
            </button>

            <button type="button" class="btn btn-primary"
                    style="float:left;position:absolute;background: #46a546 !important;border: 1px solid #46a546 !important;left: 125px !important;"
                    id="custom-part">Custom Part
            </button>

        </div>


        <?php } ?>
        <div id="part_details" class="col-md-12">
            <div class="table-responsive">
                <div class="">

                </div>
                <br>
                <table class="table table-on-create" id="part-table" style="">
                    <thead class="thead-dark table-bordered">
                    <tr class="">
                        <th></th>
                        <th>ID</th>
                        <th></th>
                        {{--  <th>Created By</th>--}}
                        <th>Qty</th>

                        <th>Return</th>
                        <th>Rec'd</th>
                        <th>Mfg Part #</th>
                        <th>Part Description</th>
                        <th>Tracking ID</th>
                        <th class="price">Price</th>
                        <th>UOM</th>
                        <th>Total</th>
                        <th style="display: none;">Shipping</th>
                    </tr>
                    </thead>
                    <?php $count = 1; ?>
                    @foreach($parts as $value => $option)
                        {{--  {{ dump($data[$value]) }}--}}

                            <?php $image = "";
                            $imagename = $option->image;
                            if ($imagename) {
                                //   $image = '<a title="' . $option->part_description . '" target="_blank"                                                href="/partfile/download/' . $option->part_option_id . '"><i class="fas fa-image"></i></a>';

                                $image = '<a id="show-image" data-item-id="' . $option->id . '" title="' . $option->part_description . '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';

                            } ?>
                        <tr class="data-row" id="tr_{{$count}}">
                                <?php //dd($data); ?>
                            <td> <?php if ($warranty->status == "New (HOLD)" || $warranty->status == "Info Required"){ ?>
                                <a id="edit-item" href="javascript:;"
                                   data-item-id="{{ $option->id}}"
                                   title="Edit"><i class="fas fa-edit"></i></a>
                                &nbsp;
                                <a title="Delete" href="javascript:;"
                                   onclick="return  deletePartTableRow($(this), {{ $option->price }}, {{ $option->quantity }}, {{ $count }}, 'parts')"
                                   id="part-table-delete"
                                   data-part_option_price="{{ $option->price }}">
                                    <i class="fas fa-trash" style="color: #d52a1a"></i>
                                </a><?php } ?></td>

                            <td class="c">{{ $count }}</td>
                            <td style="display: none;"
                                class="result_id">c_{{ $option->warranty_parts_id}}</td>
                            <td class="image"><?= $image ?></td>
                            {{-- <td class="created_by">{{$option->name}}</td>--}}
                            <td class="qty" data-value="{{ $option->quantity }}"
                                id="qty_{{ $count }}">{{$option->quantity}}</td>

                            <td id="return" class="return"><input type="checkbox" id="return"
                                                                  <?php if ($option->return == 1) echo "checked"; ?> disabled>
                            </td>
                            <td id="recieved" class="recieved"><input type="checkbox"
                                                                      id="recieved"
                                                                      <?php if ($option->recieved == 1) echo "checked"; ?> disabled>
                            </td>
                            <td class="mfg_part">{{$option->mfg_part}}</td>
                            <td class="desc">{{$option->part_description}}</td>
                            <td class="track_id">@if(@$partstracking[$option->id] != "")
                                        <?php
                                        if (filter_var(@$partstracking[ $option->id ],
                                            FILTER_VALIDATE_URL)) {
                                            echo '<a href="' . @$partstracking[ $option->id ] . '" target="_blank" style="text-decoration:none;">' . @$partstracking[ $option->id ] . '</a>';
                                        } else {
                                            echo @$partstracking[ $option->id ];
                                            // my else codes goes
                                        }
                                        ?>
                                @endif</td>
                            <td class="price"
                                id="price_c_{{ $option->warranty_parts_id}}">
                                    <?php $partprice = ($partpercentage / 100) * $option->price;

                                    $final = $option->price + $partprice; ?>
                                    <!-- Don't add $ sign--><span
                                    class="text-right">${{ number_format((float)$final, 2, '.', '') }}</span>
                            </td>

                            <td class="uom">{{$option->uom}}</td>

                                <?php $finalAmount = $option->price * $option->quantity; ?>
                            <td class="sub" id="sub_{{ $count }}" align="right"
                                data-value="{{ $option->quantity }}">
                                                        <span
                                                            class="text-right">${{ number_format((float)$finalAmount, 2, '.', ',') }}</span>
                            </td>
                            <td></td>
                            <td id="type_c_{{ $option->warranty_parts_id}}"
                                style="display: none;">part
                            </td>
                                <?php $count++; ?>
                        </tr>
                    @endforeach

                    @foreach($custom_parts as $value => $option)
                        {{--  {{ dump($data[$value]) }}--}}


                        <tr class="data-row" id="tr_{{$count}}">
                                <?php //dd($data); ?>
                            <td> <?php if ($warranty->status == "New (HOLD)"){ ?><a
                                    id="edit-item" href="javascript:;"
                                    data-item-id="{{ $option->id}}"
                                    title="Edit"><i class="fas fa-edit"></i></a>
                                &nbsp;
                                <a title="Delete" href="javascript:;"
                                   onclick="return  deletePartTableRow($(this), {{ $option->unit_price }}, {{ $option->quantity }}, {{ $count }}, 'custom_parts')"
                                   id="part-table-delete"
                                   data-part_option_price="{{ $option->unit_price }}">
                                    <i class="fas fa-trash" style="color: #d52a1a"></i>
                                </a><?php } ?></td>

                            <td class="c">{{ $count }}</td>
                            <td style="display: none;"
                                class="result_id">c_{{ $option->id}}</td>
                            <td class="image"></td>
                            {{-- <td class="created_by">{{$option->name}}</td>--}}
                            <td class="qty" data-value="{{ $option->quantity }}"
                                id="qty_{{ $count }}">{{$option->quantity}}</td>

                            <td id="return" class="return"><input type="checkbox" id="return"
                                                                  <?php if ($option->return == 1) echo "checked"; ?> disabled>
                            </td>
                            <td id="recieved" class="recieved"><input type="checkbox"
                                                                      id="recieved"
                                                                      <?php if ($option->recieved == 1) echo "checked"; ?> disabled>
                            </td>
                            <td class="mfg_part"></td>
                            <td class="desc">{{$option->part_description}}</td>
                            <td class="track_id">
                                @if(@$partscustomtracking[$option->id] != "")

                                        <?php
                                        if (filter_var(@$partscustomtracking[ $option->id ],
                                            FILTER_VALIDATE_URL)) {
                                            echo '<a href="' . @$partscustomtracking[ $option->id ] . '" target="_blank" style="text-decoration:none;">' . @$partscustomtracking[ $option->id ] . '</a>';
                                        } else {
                                            echo @$partscustomtracking[ $option->id ];
                                            // my else codes goes
                                        }
                                        ?>
                                @endif</td>
                            <td class="price"
                                id="price_c_{{ $option->id}}">

                                <!-- Don't add $ sign--><span
                                    class="text-right"> ${{ number_format((float)$option->unit_price, 2, '.', '') }}</span>
                            </td>

                            <td class="uom"></td>


                            <td class="sub" id="sub_{{ $count }}" align="right"
                                data-value="{{ $option->quantity }}">
                                                        <span
                                                            class="text-right"> ${{ number_format((float)$option->sub_total, 2, '.', '') }}</span>
                            </td>
                            <td></td>
                            <td id="type_c_{{ $option->id}}" style="display: none;">custom</td>
                                <?php $count++; ?>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog"
         aria-labelledby="edit-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Edit Qty</h5>
                    <button type="button" class="close" data-dismiss="modal"
                            aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="attachment-body-content">
                    <div class="card text-white bg-dark mb-0">
                        <!-- desc -->
                        <div class="form-group">
                            <label class="col-form-label" for="modal-input-id">Qty</label>
                            <input type="number" name="" class="form-control" id="modal-qty"
                                   required min="1"
                                   data-qty="">
                        </div>
                        <!-- /desc -->
                        <input type="hidden" name="part-id" class="form-control" id="part-id"
                               required>

                        <input type="hidden" name="counter-id" class="form-control"
                               id="counter-id"
                               required>
                        <input type="hidden" name="sub_total_hidden" class="form-control"
                               id="sub_total_hidden"
                               required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="edit-submit"
                            data-dismiss="modal">
                        Update
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close
                    </button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="show-image-modal" tabindex="-1" role="dialog"
         aria-labelledby="show-image-modal-label"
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


                        <div id="attachmentimage"></div>


                    </div>
                </div>


                <div class="modal-footer">
                    <a href="/partfile/download/" id="download_attachment">
                        <button type="button" class="btn btn-primary" id="image-submit">Download
                            All
                        </button>
                    </a>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close
                    </button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="new-part-modal" tabindex="-1" role="dialog"
         aria-labelledby="edit-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Claim Part - New Part</h5>
                    <button type="button" class="close" data-dismiss="modal"
                            aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="attachment-body-content">
                    <div class="card text-white bg-dark mb-0">
                        <form id="new-part-modal-form">
                            <!-- desc -->
                            <div class="form-group">
                                <label class="col-form-label" for="modal-part-desc">Part
                                    Description:</label>
                                <input type="text" name="" class="form-control"
                                       id="modal-part-desc" required>
                            </div>
                            <!-- /desc -->
                            <!-- Qty -->
                            <div class="form-group">
                                <label class="col-form-label"
                                       for="modal-part-qty">Quantity:</label>
                                <input type="number" name="" class="form-control"
                                       id="modal-part-qty" required min="1" data-qty="">
                            </div>
                            <!-- /Qty -->

                            <div class="form-group">
                                <input type="checkbox" class="btn btn-primary"
                                       id="new-do-not-ship" value="1">
                                <label class="col-form-label" for="new-do-not-ship">Do Not
                                    Ship</label>

                            </div>

                            <!-- Unit price -->
                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-unit_price-new">Unit
                                    Price:</label>
                                <input type="number" name="modal-input-unit_price-new"
                                       class="form-control"
                                       id="modal-input-unit_price-new" required>
                            </div>
                            <!-- /Unit price -->

                            <!-- /Comment -->
                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-mfg-comment-new">Comment</label>
                                <input type="text" name="modal-input-mfg-comment-new"
                                       class="form-control"
                                       id="modal-input-mfg-comment-new" required>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn green-btn" id="new-submit"
                            data-dismiss="modal">
                        Save
                    </button>
                    <button type="button" class="btn red-btn" data-dismiss="modal">Close
                    </button>
                </div>
            </div>
        </div>
    </div>

<script>

    $(document).ready(function () {



    $('#part').select2({
        ajax: {
            url: '/parts/search-product-parts',
            type: "post",
            dataType: 'json',
            delay: 250,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: function (params) {
                let manufacture = {{$part_manufacturer_id}};
                let manufacture_text = "{{$boat->mfg}}";
                //let order_id = $('#hull_id').val();
                let year_id = $('#year_id').val();
                let model_id = $('#model_id').val();
                return {
                    manufacturer_id: manufacture,
                    manufacture_text: manufacture_text.trim(),
                    //    order_id:order_id,
                    year_id: year_id,
                    model_id: model_id,
                    searchTerm: params.term // search term
                };
            },
            processResults: function (response, params) {
                var page = params.page || 1;
                return {
                    results: response.results,
                    pagination: {
                        more: (page * 30) < response.total_count,
                    }

                };

            },
            cache: true
        }
    });







    function deletePartTableRow(_this, price, qty, count, type) {

        var conf = confirm("Are you sure you want to Delete Part ID " + count + '?');

        if (conf == true) {


            let existing_total = $('#total_parts').text().replace(/[$,]/g, '');

            let total_claim = $('#total_claim').text().replace(/[$,]/g, '');
            var row = $(_this).closest(".data-row");
            var quantity = row.children(".qty").text();

            var part_id = row.children(".result_id").text();

            var warranty_id = {{$warranty->id}};

            var price = row.children(".price").text().replace(/[$,]/g, '');

            var p = parseFloat(price) * parseInt(quantity);

            var final_toal = existing_total - p;

            var final_total_claim = total_claim - p;

            if (final_toal < 0) {
                $('#total_parts').text(0);
            } else {
                /*$('#total_parts').text(('$' + final_toal.toFixed(2)));
                $('#total_claim').text(('$' + final_total_claim.toFixed(2)));*/

                $('#total_parts').text(formatNumber(final_toal));
                $('#total_claim').text(formatNumber(final_total_claim));
            }


            $(_this).closest('tr').remove();

            let rowCount = $('#part-table tr').length;
            if (rowCount > 1) {
                $('#btn-show').css('display', 'block');
            } else {
                $('#btn-show').css('display', 'none');
            }

            var total_labor = $('#total_labor').text().replace(/[$,]/g, '');
            var total_parts = $('#total_parts').text().replace(/[$,]/g, '');
            var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');

            $.ajax({
                url: '/warrantyapi/delete-parts',
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    'part_id': part_id,
                    'warranty_id': warranty_id,
                    'user_id': {{$warranty->user_id}},
                    'partpercentage': {{$partpercentage}},
                    total_labor: total_labor,
                    total_parts: total_parts,
                    total_shipping: total_shipping,
                    type: type,
                },
                success: function (result) {


                    alert('Part Deleted');

                    let partscount = $('#partscount').text().replace('(', '');

                    partscount = partscount.replace(')', '');

                    let partsc = parseInt(partscount) - parseInt(1);

                    $('#partscount').text('(' + partsc + ')');

                }
            });

        }
    }






        $('#editwarranty_desc').on('hide.bs.modal', function () {
            $('#editwarrantydescmodal').val('');
            $('#editwarranty_description').val('');
        });

        $('#description-submit').on('click', function () {

            var attachment_desc = $("#editwarranty_description").val();
            var attachment_id = $("#editwarrantydescmodal").val();

            if (attachment_desc == "") {
                alert('Please enter description');
                return false;
            }

            $.ajax({
                url: '/warrantyapi/edit-warranty-description',
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    'order_id': {{$warranty->id}},
                    'attachment_desc': attachment_desc,
                    'attachment_id': attachment_id,
                    'type': 'warranty',

                },
                success: function (result) {

                    alert('Description Updated');
                    $('#imagedesc_' + attachment_id).text(result);
                    $('.imagedesc_' + attachment_id).text(result);


                }
            });

        });



        $('#update-form').on('click', function () {


            let part_id = $('#part').val();
            if (part_id < 1) {
                alert('Please select a Part');
                return false;
            }

            let manufacturer_id = $(this).data('add-id');
            let qty = $('#qty').val();

            let table_counter = 0;
            let last_counter = $('#part-table tr').last().attr('id');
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


            var donotshipchecked = '';
            var dns = 0;
            var total_labor = $('#total_labor').text().replace(/[$,]/g, '');
            var total_parts = $('#total_parts').text().replace(/[$,]/g, '');
            var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');

            if ($('#do-not-ship').is(':checked')) {

                donotshipchecked = "checked";
                dns = 1;
            }
            let user_id = <?= $warranty->user_id ?>;
            $.ajax({
                url: '/warrantyapi/add-part-warranty',
                type: 'POST',
                data: {
                    part_id: part_id,
                    user_id: user_id,
                    qty: qty,
                    dns: dns,
                    manufacturer_id: {{$part_manufacturer_id}},
                    warranty_id: {{$warranty->id}},
                    partpercentage: {{$partpercentage}},
                    total_labor: total_labor,
                    total_parts: total_parts,
                    total_shipping: total_shipping,


                },
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (result) {
                    var newprice = (<?= $partpercentage ?> / 100) * result.price;

                    var nprice = parseFloat(newprice) + parseFloat(result.price);


                    let sub_price = '$' + (nprice).toFixed(2);
                    let sub_total = $('#qty').val() * parseFloat(nprice);
                    sub_total = '$' + sub_total.toFixed(2);

                    let imagename = result.image;
                    let image = "";
                    if (imagename) {
                        image = '<a id="show-image" data-item-id="' + result.id + '" title="' + result.part_description + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';

                    }

                    let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                        '<td><a id="edit-item" href="javascript:;" data-item-id="' + result.warranty_parts_id + '" title="Edit"><i class="fas fa-edit"></i></a> &nbsp;</td>' +
                         '<a class="fid" title="Delete" href="javascript:;" onclick="return deletePartTableRow($(this),' + result.warranty_parts_id + ',' + qty + ',' + table_counter + ',\'parts\')" id="part-table-delete" data-id=' + result.warranty_parts_id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                        '<td class="c">' + table_counter + '</td>' +
                        '<td class="result_id" style="display: none;">c_' + result.warranty_parts_id + '</td>' +
                        '<td class="image"> ' + image + '</td>' +
                        /* '<td class="created_by"> <?= \Illuminate\Support\Facades\Auth::user()->name ?></td>' +*/
                        '<td id="qty_' + table_counter + '" class="qty" data-value="' + qty + '">' + qty + '</td>' +
                        /*'<td id="do_not_ship" class="do_not_ship" ><input type="checkbox" id="donotship" ' + donotshipchecked + '></td>' +*/
                        '<td id="returned" class="returned" ><input type="checkbox" id="returned" disabled="disabled"></td>' +
                        '<td id="recieved" class="recieved" ><input type="checkbox" id="recieved" disabled="disabled"></td>' +
                        '<td class="mfg_part">' + result.mfg_part + '</td>' +
                        '<td class="desc">' + result.part_description + '</td>' +
                        '<td class="track_id"></td>' +
                        '<td align="right" class="price" id="price_c_' + result.warranty_parts_id + '">' + sub_price + '</td>' +
                        '<td class="uom">' + result.uom + '</td>' +
                        '<td align="right" class="sub" id="sub_' + table_counter + '">' + sub_total + '</td>' +
                        '<td class="shipping"></td>' +
                        '</tr>';

                    $('#part-table').append(html);

                    //Updating final price
                    $('#modal-qty').val(qty);
                    let price = parseFloat(nprice) * qty;
                    let final_price = parseFloat($('#total_parts').text().replace(/[$,]/g, '')) + parseFloat(price);

                    let final_total_price = parseFloat($('#total_claim').text().replace(/[$,]/g, '')) + parseFloat(price);
                    /*$('#total_parts').text('$' + final_price.toFixed(2));
                    $('#total_claim').text('$' + final_total_price.toFixed(2));*/

                    $('#total_parts').text(formatNumber(final_price));
                    $('#total_claim').text(formatNumber(final_total_price));

                    let partscount = $('#partscount').text().replace('(', '');

                    partscount = partscount.replace(')', '');


                    if (partscount == "") {

                        partscount = 0;
                    }

                    let partsc = parseInt(partscount) + parseInt(1);

                    $('#partscount').text('(' + partsc + ')');

                    $('#btn-show').css('display', 'block');

                }
            });
        });


        $(document).on('click', "#edit-item", function () {

            $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
            var options = {
                'backdrop': 'static'
            };
            $('#edit-modal').modal(options);
        });

        $(document).on('click', "#custom-part", function () {

            $(this).addClass('new-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
            var options = {
                'backdrop': 'static'
            };
            $('#new-part-modal').modal(options);
        });


        $('#show-image-modal').on('hide.bs.modal', function () {
            $('.show-image-trigger-clicked').removeClass('show-image-trigger-clicked')
            //  $("#modelformoptions").trigger("reset");
            $('#attachmentimage').html('');
        })

        $(document).on('click', "#show-image", function (e) {

            $(this).addClass('show-image-trigger-clicked');
            var dl = $(".show-image-trigger-clicked");
            var row = dl.closest(".data-row");
            var parts_id = dl.data('item-id');
            // console.log(parts_id);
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
                    $('#attachmentimage').html(res);
                    $('#show-image-modal').modal(options)

                }
            });
            e.preventDefault();

        });

        function formatNumber(num) {
            return '$' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

    });
</script>
