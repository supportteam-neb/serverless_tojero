
@php
    $userTz = auth()->user()->timezone ?? config('app.timezone');
@endphp
<h5>Review Part Order </h5>


<div class="alert alert-info">
    <strong>Review Mode:</strong>
    Please verify Parts, Attachments and Notes before submitting.
</div>

{{-- PARTS --}}
<div class="mt-3">
    <div class="d-flex justify-content-between">
        <h6>Parts</h6>
        <button class="btn btn-sm btn-link edit-step" data-step="2">Edit</button>
    </div>
    <div class="table-responsive">
                        <table class="table table-on-create" id="review-part-table" style="">
                            <thead class="thead-dark table-bordered">
                            <tr>
                                <th>ID</th>
                                <th></th>
                                <th>Desc</th>
                                <th>Tracking ID</th>
                                <th>Mfg {{ $orgsettings->part ?? 'Part' }} #</th>
                                <th>Qty Req</th>
                                <th>UOM</th>
                                <th>Mfg Comment</th>
                                <th class="price text-right">Dealer Price</th>
                                <th class=" text-right">Discount</th> {{-- 🆕 --}}

                                <th class="retailprice text-right">Retail Price</th>
                                <th class="text-right">Sub-Total</th>
                            </tr>
                            </thead>

                            <?php $count = 1; ?>

                            {{-- ================== PART ORDER OPTION ================== --}}
                            @foreach($part_option as $option)
                                    <?php
                                    $image = '';
                                    if (!empty($option->image)) {
                                        $image = '<a id="show-image-review" data-item-id="' . $option->part_option_id . '"
                        title="' . e($option->part_description) . '"
                        style="margin: 0 auto;display: inline;cursor: pointer">
                        <i class="fas fa-paperclip"></i></a>';

                                    }

                                    $color = (trim(strtolower($option->back_ordered)) === "yes")
                                        ? "#b15353; color:#fff;"
                                        : "white";
                                    $finalPrice = $option->final_price ?? $option->price;

                                    // 🧮 Format discount display
                                    $discountDisplay = '-';
                                    if (!empty($option->discount) && $option->discount > 0) {
                                        $discountDisplay = $option->discount_type === 'percent'
                                            ? rtrim(rtrim(number_format($option->discount, 2), '0'), '.') . '%'
                                            : '$' . number_format((float)$option->discount, 2, '.', '');
                                    }
                                    ?>
                                <tr class="data-row" id="tr_{{ $count }}">
                                    <td class="c">{{ $count }}</td>
                                    <td style="display:none;" class="result_id">{{ $option->part_option_id }}</td>
                                    <td class="image">{!! $image !!}</td>
                                    <td class="desc">{{ $option->part_description }}</td>
                                    <td class="track_id">
                                        @if(!empty($partstracking[$option->id]))
                                            @php $track = $partstracking[$option->id]; @endphp
                                            @if(filter_var($track, FILTER_VALIDATE_URL))
                                                <a href="{{ $track }}" target="_blank" style="text-decoration:none;">{{ $track }}</a>
                                            @else
                                                {{ $track }}
                                            @endif
                                        @endif
                                    </td>
                                    <td class="mfg_part">{{ $option->mfg_part }}</td>
                                    <td class="qty" id="qty_{{ $count }}" style="background: {{ $color }}">{{ $option->qty }}</td>
                                    <td class="uom">{{ $option->uom }}</td>
                                    <td class="note">{{ $option->note }}</td>

                                    <td class="price text-right">${{ number_format((float)$option->price, 2, '.', '') }}</td>
                                    <td class="text-right">{{ $discountDisplay }}</td> {{-- 🆕 --}}

                                    <td class="retailprice text-right">${{ number_format((float)$option->retail_price, 2, '.', '') }}</td>
                                    <td class="sub text-right">${{ number_format((float)$option->sub_total, 2, '.', '') }}</td>

                                        <?php $count++; ?>
                                </tr>
                            @endforeach

                            {{-- ================== CUSTOM PARTS ================== --}}
                            @foreach($customparts as $option)
                                    <?php
                                    $finalPrice = $option->final_price ?? $option->price;
                                    $discountDisplay = '-';
                                    if (!empty($option->discount) && $option->discount > 0) {
                                        $discountDisplay = $option->discount_type === 'percent'
                                            ? rtrim(rtrim(number_format($option->discount, 2), '0'), '.') . '%'
                                            : '$' . number_format((float)$option->discount, 2, '.', '');
                                    }
                                    ?>
                                <tr class="data-row" id="tr_{{ $count }}">
                                    <td class="c">{{ $count }}</td>
                                    <td style="display:none;" class="result_id">{{ $option->id }}</td>
                                    <td class="image"></td>
                                    <td class="desc">{{ $option->part_description }}</td>
                                    <td class="track_id">
                                        @if(!empty($partscustomtracking[$option->id]))
                                            @php $track = $partscustomtracking[$option->id]; @endphp
                                            @if(filter_var($track, FILTER_VALIDATE_URL))
                                                <a href="{{ $track }}" target="_blank" style="text-decoration:none;">{{ $track }}</a>
                                            @else
                                                {{ $track }}
                                            @endif
                                        @endif
                                    </td>
                                    <td class="mfg_part">{{ $option->mfg_part }}</td>
                                    <td class="qty">{{ $option->qty }}</td>
                                    <td class="uom">{{ $option->uom }}</td>
                                    <td class="note">{{ $option->mfg_comment }}</td>

                                    <td class="price text-right">${{ number_format((float)$option->price, 2, '.', '') }}</td>
                                    <td class="text-right">{{ $discountDisplay }}</td> {{-- 🆕 --}}

                                    <td class="retailprice text-right">${{ number_format((float)$option->retail_price, 2, '.', '') }}</td>
                                    <td class="sub text-right">${{ number_format((float)$option->sub_total, 2, '.', '') }}</td>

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
        <button class="btn btn-sm btn-link edit-step" data-step="3">Edit</button>
    </div>
    <div class="table-responsive">
    <table class="table table-on-create" id="review-attachment-table"
           style="margin-top: 30px;">
        <thead class="thead-dark table-bordered">
        <tr class="">

            <th>ID</th>
            {{--<th>Created By</th>--}}
            <th>Date</th>
            <th>Name</th>
            <th>Description</th>

        </tr>
        </thead>

        <?php $count = 1; if (@$attachments) { ?>
        @foreach(@$attachments as  $value => $option)

            <tr class="data-row" id="tr_{{$count}}">
                    <?php //dd($data); ?>

                <td class="c">{{ $count }}</td>
                <td style="display: none;" class="result_id">{{ $option->id}}</td>
                {{--<td class="created_by">{{$option->name}}</td>--}}
                <td class="created_from">{{ \Carbon\Carbon::parse($option->updated_at, 'UTC')->setTimezone($userTz)->format('Y-m-d H:i:s') }}</td>
                <td class="image_name"><a id="show-attachment-part"
                                          data-item-id="{{ $option->id }}"
                                          title="{{ $option->filename }}"
                                          style="margin: 0 auto;display: inline;cursor: pointer">{{$option->filename}} </a>
                </td>
                <td class="imagedesc_{{$option->id}}">{{$option->description }}</td>

                    <?php $count++; ?>
            </tr>
        @endforeach
        <?php } ?>
    </table>
    </div>
</div>

{{-- NOTES --}}
<div class="mt-4">
    <div class="d-flex justify-content-between">
        <h6>Notes</h6>
        <button class="btn btn-sm btn-link edit-step" data-step="4">Edit</button>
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
    <button class="btn btn-secondary" onclick="goStep(4)">Back</button>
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
