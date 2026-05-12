
@php
    $userTz = auth()->user()->timezone ?? config('app.timezone');
@endphp
<h5>Review Warranty Claim</h5>


<div class="alert alert-info">
    <strong>Review Mode:</strong>
    Please verify Parts, Labour, Attachments and Notes before submitting.
</div>

{{-- PARTS --}}
<div class="mt-3">
    <div class="d-flex justify-content-between">
        <h6>Parts</h6>
        <button class="btn btn-sm btn-link edit-step" data-step="3">Edit</button>
    </div>

            <br>
    <div class="table-responsive">
            <table class="table table-on-create" id="review-part-table" style="">
                <thead class="thead-dark table-bordered">
                <tr class="">

                    <th>ID</th>
                    <th></th>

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

                            $image = '<a id="show-image-review" data-item-id="' . $option->id . '" title="' . $option->part_description . '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';

                        } ?>
                    <tr class="data-row" id="tr_{{$count}}">
                            <?php //dd($data); ?>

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

{{-- LABOUR --}}
<div class="mt-4">
    <div class="d-flex justify-content-between">
        <h6>Labour</h6>
        <button class="btn btn-sm btn-link edit-step" data-step="4">Edit</button>
    </div>
    <div class="table-responsive">
    <table class="table table-on-create" id="review-labor-table" style="margin-top: 30px;">
        <thead class="thead-dark table-bordered">
        <tr class="">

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

{{-- ATTACHMENTS --}}
<div class="mt-4">
    <div class="d-flex justify-content-between">
        <h6>Attachments</h6>
        <button class="btn btn-sm btn-link edit-step" data-step="5">Edit</button>
    </div>
    <div class="table-responsive">
    <table class="table table-on-create" id="review-attachment-table"
           style="margin-top: 30px;">
        <thead class="thead-dark table-bordered">
        <tr class="">

            <th>ID</th>

            <th>Date</th>
            <th>Name</th>
            <th>Description</th>

        </tr>
        </thead>

        <?php $count = 1; ?>
        @foreach($attachments as  $value => $option)

            <tr class="data-row" id="tr_{{$count}}">
                    <?php //dd($data); ?>
                <td class="c">{{ $count }}</td>
                <td style="display: none;" class="result_id">{{ $option->id}}</td>
                {{--<td class="created_by">{{$option->name}}</td>--}}
                <td class="created_from">{{ \Carbon\Carbon::parse($option->updated_at, 'UTC')->setTimezone($userTz)->format('Y-m-d H:i:s') }}</td>
                <td class="image_name"><a id="show-attachment-warranty"
                                          data-item-id="{{ $option->id }}"
                                          title="{{ $option->filename }}"
                                          style="margin: 0 auto;display: inline;cursor: pointer">{{$option->filename}}</a>
                </td>

                <td class="imagedesc_{{$option->id}}">{{$option->description }}</td>
                    <?php $count++; ?>
            </tr>
        @endforeach
    </table>
    </div>
</div>

{{-- NOTES --}}
<div class="mt-4">
    <div class="d-flex justify-content-between">
        <h6>Notes</h6>
        <button class="btn btn-sm btn-link edit-step" data-step="6">Edit</button>
    </div>
    <div class="table-responsive">
    <table class="table table-on-create" id="review-notes-table"
           style="margin-top: 30px;">
        <thead class="thead-dark table-bordered">
        <tr class="">

            <th width="3%">ID</th>
            <th width="10%">Date</th>
            <th width="20%">From</th>
            <th>Note</th>

        </tr>
        </thead>
        <?php $count = 1; ?>

        @foreach($notes as $value => $option)
            {{--  {{ dump($data[$value]) }}--}}
            <tr class="data-row" id="tr_{{$count}}">
                    <?php //dd($data); ?>

                <td class="c">{{ $count }}</td>
                <td style="display: none;"
                    class="result_id">{{ $option->id}}</td>
                <td class="created_from">
                    {{ \Carbon\Carbon::parse($option->created_at, 'UTC')->setTimezone($userTz)->format('Y-m-d H:i:s') }}
                </td>
                <td class="created_by">{{$option->name}}</td>
                <td class="notes_desc preserveLines">{{$option->notes}}</td>

                    <?php $count++; ?>
            </tr>
        @endforeach

    </table>
    </div>
</div>




<div class="mt-4">
    <button class="btn btn-secondary" onclick="goStep(6)">Back</button>
    <button class="btn green-btn" id="final-submit">Submit Claim</button>
</div>

<div class="modal fade" id="show-image-modal-review" tabindex="-1" role="dialog"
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


                    <div id="attachmentimagereview"></div>


                </div>
            </div>


            <div class="modal-footer">

                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close
                </button>
            </div>

        </div>
    </div>
</div>

<script>

    $('#show-image-modal-review').on('hide.bs.modal', function () {
        $('.show-image-trigger-clicked').removeClass('show-image-trigger-clicked')
        //  $("#modelformoptions").trigger("reset");
        $('#attachmentimage').html('');
    })

    $(document).on('click', "#show-image-review", function (e) {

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
           //     $("#download_attachment").attr("href", "/partfile/download/" + parts_id);
                $('#attachmentimagereview').html(res);
                $('#show-image-modal-review').modal(options)

            }
        });
        e.preventDefault();

    });

</script>
