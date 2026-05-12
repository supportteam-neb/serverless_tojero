

            @if($manufacturer->mfg_status == 'Drafted' || $manufacturer->mfg_status == 'Info Required')
                <div class="row">
                    <div class="col-sm-3">
                        <div class="form-group" id="year-select">
                            <strong>Year</strong>
                            <select id="year_id" class="form-control" name="">
                                <option value="" selected value>Select Year</option>
                                @foreach ($years as $key => $value)
                                    <option value="{{$value->id}}" name="{{$value->year}}">
                                        {{$value->year}}
                                    </option>
                                @endforeach
                            </select>
                            {{--  <input type="hidden" disabled name="year_id" id="year_id"
                                     value="{{$year_model['year_id']}}">

                              <input type="text" class="form-control" disabled name="year_name" id="year_name"
                                     value="{{$year_model['year_name']}}">--}}
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group" id="model-select">
                            <strong>Model</strong>

                            <select id="model_id" class="form-control" name="">Select Model</select>
                            {{-- <input type="text" class="form-control" disabled name="model_name" id="model_name"
                                    value="{{$year_model['model_name']}}">
                             <input type="hidden" disabled name="model_id" id="model_id"
                                    value="{{$year_model['model_id']}}">--}}
                        </div>
                    </div>

                </div>

            @endif



            @if($manufacturer->mfg_status == 'Drafted' || $manufacturer->mfg_status == 'Info Required')
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group" id="part-select">
                            <strong>Part</strong>
                            <select id="part" class="form-control" name="part" required>
                                {{-- <option value="" disabled selected value>Select Part</option>
                                 @foreach ($parts as $key => $part)
                                     <option value="{{$part->id}}" name="">
                                         {{$part->mfg_part.' - '.$part->part_description.' ('.$part->uom.')'}}
                                     </option>
                                 @endforeach--}}
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="qty" style="display: block;"><strong>Qty
                                    Ship</strong></label>
                            <input type="number" class="form-control qty" id="qty" value="1"
                                   style="display: block;">
                        </div>
                        <button type="button" class="btn green-btn"
                                style="float: right;margin:0px;"
                                id="part-searching">
                            Advanced Search
                        </button>
                        <button type="button" class="btn  update-form-for-admin black-btn"
                                id="update-form"
                                data-add-id="{{ $manufacturer->manufacturer_id }}">Add
                        </button>
                        <span id="showdd-image" class="update-form-for-admin"></span>

                        <button style="float: right;margin-right:5px;" type="button"
                                class="btn green-btn" id="custom-part">Add Custom Part
                        </button>
                    </div>
                    <div id="part_details" class="col-md-12">
                        <div class="table-responsive">
                            <div class="">

                            </div>
                            <br>
                            <table class="table table-on-create" id="part-table" style="">
                                <thead class="thead-dark table-bordered">
                                <tr>
                                    <th></th>
                                    <th>ID</th>
                                    <th></th>
                                    <th>Desc</th>
                                    <th>Tracking ID</th>
                                    <th>Mfg {{ $orgsettings->part ?? 'Part' }} #</th>
                                    <th>Qty Req</th>
                                    <th>UOM</th>
                                    <th>Mfg Comment</th>
                                    <th class="price text-right">Dealer Price</th>
                                    <th class="discount text-right">Discount</th> {{-- 🆕 --}}

                                    <th class="retailprice text-right">Retail Price</th>
                                    <th class="text-right">Sub-Total</th>
                                </tr>
                                </thead>

                                    <?php $count = 1; ?>

                                {{-- ======================== PART ORDER OPTION ======================== --}}
                                @foreach($part_option as $option)
                                        <?php
                                        $image = '';
                                        if (!empty($option->image)) {
                                            $image = '<a id="show-image" data-item-id="' . $option->part_option_id . '" title="' . $option->part_description . '" style="margin: 0 auto;display: inline;cursor: pointer">
                        <i class="fas fa-paperclip"></i>
                      </a>';
                                        }

                                        $color = (trim(strtolower($option->back_ordered)) === "yes")
                                            ? "#b15353; color:#fff;"
                                            : "white";
                                        $discountDisplay = '-';
                                        $finalPrice = $option->final_price ?? $option->price;

                                        if (!empty($option->discount) && (float)$option->discount > 0) {
                                            $discountDisplay = $option->discount_type === 'percent'
                                                ? rtrim(rtrim(number_format($option->discount, 2), '0'), '.') . '%'
                                                : '$' . number_format((float)$option->discount, 2, '.', '');
                                        }
                                        ?>
                                    <tr class="data-row" id="tr_{{ $count }}">
                                        <td>
                                            <a id="edit-item" href="javascript:;" data-item-id="{{ $option->part_option_id }}" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            &nbsp;
                                            <a title="Delete" href="javascript:;" onclick="return deletePartTableRow($(this), {{ $option->id }}, 'part', {{ $option->part_option_id }})"
                                               id="part-table-delete" data-part_option_price="{{ $option->price }}">
                                                <i class="far fa-trash-alt" style="color: #d52a1a"></i>
                                            </a>
                                        </td>

                                        <td class="c">{{ $count }}</td>
                                        <td style="display: none;" class="result_id">{{ $option->part_option_id }}</td>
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
                                        {{-- 🆕 Discount Field --}}
                                        <td class="discount text-right" data-id="{{ $option->id }}" data-type="part">
                                            @if(!empty($option->discount) && $option->discount > 0)
                                                @if($option->discount_type == 'percent')
                                                    {{ rtrim(rtrim(number_format($option->discount, 2), '0'), '.') }}%
                                                @else
                                                    ${{ number_format($option->discount, 2) }}
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td class="retailprice text-right">${{ number_format((float)$option->retail_price, 2, '.', '') }}</td>
                                        <td class="sub text-right">${{ number_format((float)$option->sub_total, 2, '.', '') }}</td>

                                        <td style="display:none;" class="part_type">part</td>
                                        <td style="display:none;" class="edit_id">{{ $option->id }}</td>
                                    </tr>
                                        <?php $count++; ?>
                                @endforeach

                                {{-- ======================== CUSTOM PARTS ======================== --}}
                                @foreach($customparts as $option)
                                        <?php
                                        $discountDisplay = '-';
                                        $finalPrice = $option->final_price ?? $option->price;
                                        if (!empty($option->discount) && (float)$option->discount > 0) {
                                            $discountDisplay = $option->discount_type === 'percent'
                                                ? rtrim(rtrim(number_format($option->discount, 2), '0'), '.') . '%'
                                                : '$' . number_format((float)$option->discount, 2, '.', '');
                                        }
                                        ?>
                                    <tr class="data-row" id="tr_{{ $count }}">
                                        <td>
                                            <a id="edit-item" href="javascript:;" data-item-id="{{ $option->id }}" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            &nbsp;
                                            <a title="Delete" href="javascript:;" onclick="return deletePartTableRow($(this), {{ $option->id }}, 'custom')"
                                               id="part-table-delete" data-part_option_price="{{ $option->price }}">
                                                <i class="far fa-trash-alt" style="color: #d52a1a"></i>
                                            </a>
                                        </td>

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
                                        <td class="discount text-right" data-id="{{ $option->id }}" data-type="custom">
                                            @if(!empty($option->discount) && $option->discount > 0)
                                                @if($option->discount_type == 'percent')
                                                    {{ rtrim(rtrim(number_format($option->discount, 2), '0'), '.') }}%
                                                @else
                                                    ${{ number_format($option->discount, 2) }}
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td class="retailprice text-right">${{ number_format((float)$option->retail_price, 2, '.', '') }}</td>
                                        <td class="sub text-right">${{ number_format((float)$option->sub_total, 2, '.', '') }}</td>

                                        <td style="display:none;" class="part_type">custom</td>
                                        <td style="display:none;" class="edit_id">{{ $option->id }}</td>
                                    </tr>
                                        <?php $count++; ?>
                                @endforeach
                            </table>
                        </div>
                    </div>

                </div>
            @else
                <div class="row">
                    <div class="col-md-12">
                        <div id="part_details" class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-on-create" id="part-table" style="">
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
                                                $image = '<a id="show-image" data-item-id="' . $option->part_option_id . '"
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
                    </div>
                </div>

            @endif

            <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="edit-modal-label"
                 aria-hidden="true">
                <div class="modal-dialog modal-sm" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="edit-modal-label">Edit Qty</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" id="attachment-body-content">
                            <div class="card text-white bg-dark mb-0">
                                <!-- desc -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">Qty</label>
                                    <input type="number" name="" class="form-control" id="modal-qty" required min="1"
                                           data-qty="">
                                </div>
                                <!-- /desc -->

                                <input type="hidden" name="part-id" class="form-control" id="part-id"
                                       required>
                                <input type="hidden" name="part-type" class="form-control"
                                       id="part-type" required>
                                <input type="hidden" name="edit-id" class="form-control"
                                       id="edit-id" required>
                                <input type="hidden" name="counter-id" class="form-control" id="counter-id"
                                       required>
                                <input type="hidden" name="sub_total_hidden" class="form-control" id="sub_total_hidden"
                                       required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn green-btn" id="edit-submit" data-dismiss="modal">
                                Update
                            </button>
                            <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="new-part-modal" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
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
                                            <label class="col-form-label" for="modal-input-desc-new">Part
                                                Description:</label>
                                            <input type="text" name="modal-input-desc-new" class="form-control"
                                                   id="modal-input-desc-new" required>
                                        </div>
                                        <!-- /desc -->

                                        <!-- MFG -->
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-mfg-new">Mfg {{ $orgsettings->part ?? 'Part' }}:</label>
                                            <input type="text" name="modal-input-mfg-new" class="form-control"
                                                   id="modal-input-mfg-new" value="Custom" disabled>
                                        </div>
                                        <!-- /MFG -->
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-mfg-comment-new">Mfg
                                                Comment</label>
                                            <input type="text" name="modal-input-mfg-comment-new" class="form-control"
                                                   id="modal-input-mfg-comment-new" disabled value="Custom">
                                        </div>

                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-uom-new">UOM</label>
                                            <input type="text" name="modal-input-uom-new" class="form-control"
                                                   id="modal-input-uom-new" required value="Each">
                                        </div>

                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-qty-new">Qty Req:</label>
                                            <input type="number" name="modal-input-qty-new" class="form-control"
                                                   id="modal-input-mfg" value="1">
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

                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn green-btn" id="new-submit" data-dismiss="modal">Submit
                                </button>
                                <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                            </div>

                        </form>
                    </div>


                </div>
            </div>


            <!-- Attachment Modal -->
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


                                <div id="attachmentimages"></div>


                            </div>
                        </div>


                        <div class="modal-footer">
                            <a href="/partfile/download/" id="download_attachment">
                                <button type="button" class="btn btn-primary" id="image-submit">Download All</button>
                            </a>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>

                    </div>
                </div>
            </div>


            <!-- Attachment Modal -->
            <div class="modal fade" id="part-searching-modal" tabindex="-1" role="dialog"
                 aria-labelledby="part-searching-modal-label"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="edit-modal-label">{{ $orgsettings->part ?? 'Parts' }} Search</h5>
                            <button type="button" class="close close_part-search" data-dismiss="modal"
                                    aria-label="Close"><span
                                    aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body" id="attachment-body-content">

                            <div class="card text-white bg-dark mb-0">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label for="parts"><strong style="color: white;">Manufacturer</strong></label>
                                            <select id="advancedparts" class="form-control" name="advancedparts" required>
                                                <option value="" disabled selected value>Select Manufacturer</option>

                                                <option value="{{$manufacturer->manufacturer_id }}"
                                                        name="{{$manufacturer->manufacturer_name}}">
                                                    {{$manufacturer->manufacturer_name}}
                                                </option>
                                                {{--@foreach ($partsearching as $key => $parts)
                                                    <option value="{{$parts->id}}" name="{{$parts->name}}">
                                                        {{$parts->name}}
                                                    </option>
                                                @endforeach--}}
                                            </select>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label for="years"><strong style="color: white;">Years</strong></label>
                                            <select id="partyears" class="form-control" name="partyears" required>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label for="models"><strong style="color: white;">Model</strong></label>
                                            <select id="partmodels" class="form-control" name="partmodels" required>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="models-options"><strong style="color: white;">Model
                                                    Category</strong></label>
                                            <select id="part-models-options" class="form-control">
                                            </select>
                                        </div>
                                        <br/>
                                        <div class="form-group col-md-12">
                                            <table class="table" id="part_desc">
                                                <thead class="thead-dark">
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th>DC {{ $orgsettings->part ?? 'Part' }} ID</th>
                                                    <th>Mfg {{ $orgsettings->part ?? 'Part' }}#</th>
                                                    <th>Category</th>
                                                    <th>{{ $orgsettings->part ?? 'Part' }} Description</th>
                                                    <th style="width: 250px !important;">Note</th>
                                                    <th>UOM</th>
                                                    <th>BO</th>
                                                    <th>Qty</th>
                                                    <th>Price</th>
                                                    <!--                                                    <th>Dealer Price</th>-->
                                                    <th></th>
                                                </tr>
                                                </thead>
                                                <tbody>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>


                            </div>

                        </div>

                    </div>
                </div>
            </div>
            <!-- /Attachment Modal -->

                <script>
                    function initQuickParts() {
                        // Put this after bootstrap.js and jquery
                        $(function () {
                            // When showing a modal, increase its z-index based on how many modals are already visible
                            $(document).on('show.bs.modal', '.modal', function () {
                                var $visible = $('.modal:visible').not(this);
                                var zIndex = 1040 + (10 * $visible.length);
                                $(this).css('z-index', zIndex);
                                // Move the backdrop behind this modal (and mark it so we don't touch other backdrops)
                                setTimeout(function () {
                                    $('.modal-backdrop').not('.modal-stack')
                                        .css('z-index', zIndex - 1)
                                        .addClass('modal-stack');
                                }, 0);
                            });

                            // When any modal is hidden, if another modal is still shown, re-add body.modal-open
                            $(document).on('hidden.bs.modal', '.modal', function () {
                                if ($('.modal.show').length) {
                                    // allow bootstrap to finish its cleanup then re-add
                                    setTimeout(function () {
                                        $('body').addClass('modal-open');
                                    }, 0);
                                }
                            });
                        });

                        $('#year_id').select2();
                        $('#model_id').select2();


                        $(document).on('click', "#part-searching", function () {
                            //  $('#parts').val('');
                            $('#partyears').val('');
                            $('#partmodels').empty();
                            $('#part-models-options').empty();
                            //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                            var options = {
                                'backdrop': 'static'
                            };
                            $('#part-searching-modal').modal(options)
                        })

                        $(document).on('click', ".close_part-search", function () {


                            $('#part_desc').html('');
                            $('#part_desc').DataTable().destroy();
                            /* $('#parts').val('');
                             $('#partyears').val('');
                             $('#partmodels').val('');
                             $('#part-models-options').val('');*/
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
                                url: '/Parts/fetchChild',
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
                            /* return '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">'+
                                 '<tr>'+
                                 '<td>Full name:</td>'+
                                 '<td>a</td>'+
                                 '</tr>'+
                                 '<tr>'+
                                 '<td>Extension number:</td>'+
                                 '<td>b</td>'+
                                 '</tr>'+
                                 '<tr>'+
                                 '<td>Extra info:</td>'+
                                 '<td>And any further details here (images etc)...</td>'+
                                 '</tr>'+
                                 '</table>';*/
                        }

                        // Add event listener for opening and closing details
                        $('#part_desc tbody').on('click', 'td.details-control', function () {
                            var tr = $(this).closest('tr');
                            var table = $('#part_desc').DataTable();
                            var row = table.row(tr);

                            if (row.child.isShown()) {
                                // This row is already open - close it
                                row.child.hide();
                                tr.removeClass('shown');
                            } else {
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

                        $('#advancedparts').on('change', function () {
                            var idBoat = this.value;
                            //$("#partyears").html('');
                            //  $("#partmodels").html('');
                            // $("#part-models-options").html('');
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
                                    $('#partyears').html('<option value="">Select Year</option>');
                                    $.each(result, function (key, value) {
                                        $("#partyears").append('<option value="' + value
                                            .id + '">' + value.year + '</option>');
                                    });

                                    $.ajaxSetup({
                                        headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                        }
                                    });

                                    var table = $('#part_desc').DataTable({
                                        "order": [[1, "asc"]],
                                        "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                        processing: true,
                                        serverSide: false,
                                        "bDestroy": true,
                                        ajax: {
                                            url: "{{ route('partssearch.search') }}",
                                            method: 'POST',
                                            data: function (d) {
                                                d.partmanufacture = {{$manufacturer->manufacturer_id }},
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
                                            {data: 'note', name: 'note', className: 'note'},
                                            {data: 'uom', name: 'uom', className: 'uom'},
                                            {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                                            {data: 'qty', name: 'qty'},
                                            {data: 'price', name: 'price', className: 'price'},
                                            {data: 'action', name: 'action', orderable: false, searchable: false},

                                        ],
                                        createdRow: function (row, data, dataIndex) {
                                            $(row).addClass('data-row');
                                        },
                                    });


                                }
                            });
                        });


                        $('#partyears').on('change', function () {
                            var year_id = this.value;
                            //var manufacture_id = $('#parts').val();
                            var manufacture_id = {{$manufacturer->manufacturer_id }};

                            // $("#partmodels").html('');
                            // $("#part-models-options").html('');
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
                                    $('#partmodels').html('<option value="">Select Model</option>');
                                    $.each(res, function (key, value) {
                                        $("#partmodels").append('<option value="' + value
                                            .id + '">' + value.name + '</option>');
                                    });

                                    //    $("#parts").prop("disabled", true);

                                    $('#part_desc').DataTable().destroy();

                                    $.ajaxSetup({
                                        headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                        }
                                    });

                                    var table = $('#part_desc').DataTable({
                                        "order": [[1, "asc"]],
                                        "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                        processing: true,
                                        serverSide: false,
                                        ajax: {
                                            url: "{{ route('partssearch.search') }}",
                                            method: 'POST',
                                            data: function (d) {
                                                d.partmanufacture = {{$manufacturer->manufacturer_id }},
                                                    d.year_id = $('#partyears').val(),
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
                                            {data: 'note', name: 'note', className: 'note'},
                                            {data: 'uom', name: 'uom', className: 'uom'},
                                            {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                                            {data: 'qty', name: 'qty'},
                                            {data: 'price', name: 'price', className: 'price'},
                                            {data: 'action', name: 'action', orderable: false, searchable: false},

                                        ],
                                        createdRow: function (row, data, dataIndex) {
                                            $(row).addClass('data-row');
                                        },
                                    });
                                }
                            });
                        });

                        $('#partmodels').on('change', function () {

                            var model_id = $('#partmodels').val();

                            var year_id = $('#partyears').val();
                            // var manufacture_id = $('#parts').val();
                            var manufacture_id = {{$manufacturer->manufacturer_id }};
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
                                        $('#part-models-options').html('<option value="">Select Model Category</option>');
                                        //  $('#models-options').append('<option value="newmodeloptions">Add New</option>');
                                        $.each(res.modelsoptions, function (key, value) {
                                            $("#part-models-options").append('<option value="' + value
                                                .id + '">' + value.category + '</option>');
                                        });
                                        //  $("#partyears").prop("disabled", true);

                                        $('#part_desc').DataTable().destroy();

                                        $.ajaxSetup({
                                            headers: {
                                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                            }
                                        });

                                        var table = $('#part_desc').DataTable({
                                            "order": [[1, "asc"]],
                                            "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                            processing: true,
                                            serverSide: false,
                                            ajax: {
                                                url: "{{ route('partssearch.search') }}",
                                                method: 'POST',
                                                data: function (d) {
                                                    d.partmanufacture = {{$manufacturer->manufacturer_id }},
                                                        d.year_id = $('#partyears').val(),
                                                        d.model_id = $('#partmodels').val(),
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
                                                {data: 'note', name: 'note', className: 'note'},
                                                {data: 'uom', name: 'uom', className: 'uom'},
                                                {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                                                {data: 'qty', name: 'qty'},
                                                {data: 'price', name: 'price', className: 'price'},
                                                {data: 'action', name: 'action', orderable: false, searchable: false},

                                            ],
                                            createdRow: function (row, data, dataIndex) {
                                                $(row).addClass('data-row');
                                            },
                                        });
                                    }
                                });
                            }
                        });

                        $('#part-models-options').on('change', function () {

                            $('#part_desc').DataTable().destroy();

                            //  $("#partmodels").prop("disabled", true);

                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });

                            var table = $('#part_desc').DataTable({
                                "order": [[1, "asc"]],
                                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                processing: true,
                                serverSide: false,
                                ajax: {
                                    url: "{{ route('partssearch.search') }}",
                                    method: 'POST',
                                    data: function (d) {
                                        // d.partmanufacture = $('#parts').val(),
                                        d.partmanufacture = {{$manufacturer->manufacturer_id }},
                                            d.year_id = $('#partyears').val(),
                                            d.model_id = $('#partmodels').val(),
                                            d.category_id = $('#part-models-options').val(),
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
                                    {data: 'note', name: 'note', className: 'note'},
                                    {data: 'uom', name: 'uom', className: 'uom'},
                                    {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                                    {data: 'qty', name: 'qty'},
                                    {data: 'price', name: 'price', className: 'price'},
                                    {data: 'action', name: 'action', orderable: false, searchable: false},

                                ],
                                createdRow: function (row, data, dataIndex) {
                                    $(row).addClass('data-row');
                                },
                            });
                        });

                        $(document).on('click', "#add-item-pc", function () {
                            $(this).addClass('parts-item-trigger-clicked');

                            var el = $(".parts-item-trigger-clicked");
                            var row = el.closest(".data-row");

                            var mfgpart = row.children(".mfg_part").text();
                            var backorder = row.children(".back_ordered").text();
                            var desc = row.children(".description").text();
                            var part_id = $(this).attr('data-item-id');
                            let manufacturer_id = {{ $manufacturer->manufacturer_id }};
                            let qty = 1;

                            if (backorder == "Yes") {
                                alert("The Part " + desc + " is Back Ordered");
                                return;
                            }

                            // Find next table row counter
                            let last_counter = $('#part-table tr').last().attr('id');
                            let table_counter = (last_counter && last_counter.includes("_"))
                                ? parseInt(last_counter.split("_")[1]) + 1
                                : 1;

                            let year_id = $('#partyears').val();
                            let model_id = $('#partmodels').val();
                            let year_name = $('#year_name').val();
                            let model_name = $('#model_name').val();
                            let final_amount = parseFloat($('#todp').text().replace(/[$,]/g, ''));

                            $.ajax({
                                url: '/parts/supersedcheck',
                                type: 'POST',
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {part_id: part_id},
                                success: function (result) {
                                    let res = result.part;

                                    // 🟢 Superseded part
                                    if (res && res.supersed == 0) {
                                        if (confirm("Part " + mfgpart + " has been superseded by Part " + res.mfg_part + ". Would you like to add the superseding part?")) {
                                            addUserPartRow(res.id, year_id, model_id, year_name, model_name, qty, table_counter);
                                        }
                                    } else {
                                        // 🟢 Regular part
                                        addUserPartRow(part_id, year_id, model_id, year_name, model_name, qty, table_counter);
                                    }
                                }
                            });
                        });


                        // 🧩 Helper to add part row
                        function addUserPartRow(part_id, year_id, model_id, year_name, model_name, qty, table_counter) {
                            $.ajax({
                                url: '/parts/api-edit-update-table/' + part_id,
                                type: 'POST',
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    quantity: qty,
                                    year_id: year_id,
                                    model_id: model_id,
                                    year: year_name,
                                    model: model_name,
                                    order_id: {{ $manufacturer->order_id }},
                                    final_amount: parseFloat($('#todp').text().replace(/[$,]/g, ''))
                                },
                                success: function (result) {
                                    let dealer_price = '$' + result.dealer_price.toFixed(2);
                                    let sub_total = '$' + (qty * result.dealer_price).toFixed(2);
                                    let retail_price = '$' + result.retail_price.toFixed(2);

                                    let image = "";
                                    if (result.image) {
                                        image = `<a id="show-image" data-item-id="${result.part_option_id}" title="${result.part_description}" style="margin:0 auto;display:inline;cursor:pointer">
                            <i class="fas fa-paperclip"></i>
                         </a>`;
                                    }

                                    let color = (result.back_ordered === "Yes") ? "red" : "white";

                                    let html = `
                <tr class="data-row" id="tr_${table_counter}" data-counter="${table_counter}">
                    <td>
                        <a id="edit-item" href="javascript:;" data-item-id="${result.id}" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a> &nbsp;
                        <a class="fid" title="Delete" href="javascript:;"
                           onclick="return deletePartTableRow($(this), ${result.id}, 'part', ${result.part_option_id})"
                           id="part-table-delete" data-id="${result.id}">
                            <i class="fas fa-trash" style="color:#d52a1a"></i>
                        </a>
                    </td>
                    <td class="c">${table_counter}</td>
                    <td class="result_id" style="display:none;">${result.id}</td>
                    <td class="image">${image}</td>
                    <td class="desc">${result.part_description}</td>
                    <td class="track_id"></td>
                    <td class="mfg_part">${result.mfg_part}</td>
                    <td id="qty_${table_counter}" class="qty" data-value="${qty}" style="background:${color}">${qty}</td>
                    <td class="uom">${result.uom}</td>
                    <td class="note">${result.note}</td>
                    <td class="price text-right" id="price_${result.id}">${dealer_price}</td>
                    <td class="discount text-right" data-id="${result.id}" data-type="part">-</td>
                    <td class="retailprice text-right" id="retailprice_${result.id}">${retail_price}</td>
                    <td class="sub text-right" id="sub_${table_counter}">${sub_total}</td>
                    <td style="display:none;" class="part_type">part</td>
                    <td style="display:none;" class="edit_id">${result.id}</td>
                </tr>`;

                                    $('#part-table').append(html);

                                    // 🧮 Update totals
                                    updateUserTotals(result.dealer_price, result.retail_price, qty);

                                    $('#btn-show').css('display', 'block');
                                },
                                error: function (xhr) {
                                    console.error("❌ Error adding part:", xhr.responseText);
                                }
                            });
                        }


                        // 🔢 Update total values
                        function updateUserTotals(dealer_price, retail_price, qty) {
                            let totalParts = parseFloat($('#todp').text().replace(/[$,]/g, '')) || 0;
                            let totalCost = parseFloat($('#total_cost').text().replace(/[$,]/g, '')) || 0;
                            let totalRetail = parseFloat($('#total_retail_parts').text().replace(/[$,]/g, '')) || 0;

                            totalParts += dealer_price * qty;
                            totalCost += dealer_price * qty;
                            totalRetail += retail_price * qty;

                            $('#todp').text(formatNumber(totalParts));
                            $('#total_cost').text(formatNumber(totalCost));
                            $('#total_retail_parts').text(formatNumber(totalRetail));
                        }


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
                                    let manufacture = {{$manufacturer->manufacturer_id}};
                                    let manufacture_text = "{{$manufacturer->manufacturer_name}}";
                                    //let order_id = $('#hull_id').val();
                                    let year_id = $('#year-select option:selected').val();
                                    let model_id = $('#model-select option:selected').val();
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
                        $('#part').on("change", function (e) {

                            //  $('#part').on('select2:close', function(e) {

                            //console.log($(this).val());
                            e.preventDefault();
                            //  var part_id = e.params.args.data.id;
                            var part_id = $(this).val();
                            var mf = $.trim($(this).text());
                            var mfg = mf.split(" ");
                            const lastItem = mfg.pop();
                            if (lastItem === "Yes") {
                                alert("The {{ $orgsettings->part ?? 'Part' }} " + mf + " is Back Ordered");
                            }
                            $.ajax({
                                url: '/parts/supersedcheck',
                                type: 'POST',
                                data: {
                                    part_id: part_id,
                                },
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function (result) {

                                    let res = result.part;

                                    e.preventDefault();
                                    if (res && res.supersed === 0) {

                                        if (confirm("{{ $orgsettings->part ?? 'Part' }} " + mfg[0] + " has been superseded by {{ $orgsettings->part ?? 'Part' }} " + res.mfg_part + ". Would you like to add the superseding {{ $orgsettings->part ?? 'Part' }}?")) {
                                            $("#part").append('<option value="' + res.id + '">' + res.mfg_part + ' ' + res.part_description + ' (' + res.uom + ')</option>');
                                            $('#part').val(res.id).trigger('change');

                                        } else {
                                            $('#part').empty().trigger("change");
                                            //$("#part").append('<option value="0"></option>');
                                            // $('#part').val(0).trigger('change');
                                        }

                                        if (result.catalog_image || result.model_image) {
                                            $('#showdd-image').html('<a id="show-image" data-item-id="' + res.id + '" title="" style="margin: 0 auto;display: inline;cursor: pointer"><i class="fas fa-paperclip"></i></a>')
                                        } else {
                                            $('#showdd-image').html('');
                                        }
                                    } else {

                                        if (result.catalog_image || result.model_image) {
                                            $('#showdd-image').html('<a id="show-image" data-item-id="' + part_id + '" title="" style="margin: 0 auto;display: inline;cursor: pointer"><i class="fas fa-paperclip"></i></a>')
                                        } else {
                                            $('#showdd-image').html('');
                                        }
                                    }


                                }
                            });
                        });
                        $('#hull_id').select2({
                            selectOnClose: true,
                            minimumInputLength: 1,
                        });

                        let date = new Date();
                        let strDate = date.getFullYear() + '/' + (date.getMonth() + 1) + '/' + date.getDate();
                        let strDateTime = date.getFullYear() + '/' + (date.getMonth() + 1) + '/' + date.getDate() + ' ' + date.getHours() + ':' + date.getMinutes() + ':' + date.getSeconds();


                        function deletePartTableRow(_this, pid, type, part_option_id) {
                            var row = $(_this).closest(".data-row");
                            var desc = row.children(".desc").text();
                            var conf = confirm("Are you sure you want to delete {{ $orgsettings->part ?? 'Part' }} " + desc + '?');

                            if (!conf) return;

                            // 🧾 Get current totals
                            let totalParts = parseFloat($('#todp').text().replace(/[$,]/g, '')) || 0;
                            let totalCost = parseFloat($('#total_cost').text().replace(/[$,]/g, '')) || 0;
                            let totalRetail = parseFloat($('#total_retail_parts').text().replace(/[$,]/g, '')) || 0;
                            let totalShipping = parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) || 0;

                            // 🧮 Extract row values
                            let quantity = parseFloat(row.find(".qty").text()) || 0;
                            let price = parseFloat(row.find(".price").text().replace(/[$,]/g, '')) || 0;
                            let retail = parseFloat(row.find(".retailprice").text().replace(/[$,]/g, '')) || 0;
                            let discountText = row.find(".discount").text().trim();

                            // Step 1️⃣: Calculate base subtotal
                            let baseSubtotal = price * quantity;
                            let subTotal = baseSubtotal;

                            // Step 2️⃣: Apply discount (if any)
                            if (discountText.includes('%')) {
                                let percent = parseFloat(discountText.replace('%', '')) || 0;
                                subTotal = baseSubtotal - (baseSubtotal * percent / 100);
                            } else if (discountText.startsWith('$')) {
                                let flat = parseFloat(discountText.replace(/[$,]/g, '')) || 0;
                                if (flat > baseSubtotal) flat = baseSubtotal;
                                subTotal = baseSubtotal - flat;
                            }

                            if (subTotal < 0) subTotal = 0;

                            // Step 3️⃣: Deduct deleted subtotal from totals
                            totalParts -= subTotal;
                            totalRetail -= retail * quantity;
                            if (totalParts < 0) totalParts = 0;
                            if (totalRetail < 0) totalRetail = 0;

                            totalCost = totalParts + totalShipping;

                            // Step 4️⃣: Update totals in DOM
                            $('#todp').text(formatNumber(totalParts));
                            $('#total_cost').text(formatNumber(totalCost));
                            $('#total_retail_parts').text(formatNumber(totalRetail));

                            // Step 5️⃣: Remove the row visually
                            row.remove();

                            // Step 6️⃣: Update backend
                            $.ajax({
                                url: '/partsadmin/delete-parts',
                                type: 'POST',
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    part_id: pid,
                                    type: type,
                                    quantity: quantity,
                                    order_id: {{$manufacturer->order_id}},
                                    part_option_id: part_option_id,
                                    final_amount: totalParts
                                },
                                success: function () {
                                    alert('✅ {{ $orgsettings->part ?? 'Part' }} Deleted Successfully');
                                },
                                error: function (xhr) {
                                    console.error('❌ Error deleting part:', xhr.responseText);
                                }
                            });
                        }


                        $('#year_id').on('change', function () {
                            let year_id = $('#year_id option:selected').val();
                            let manufacture_id = {{$manufacturer->manufacturer_id}};
                            $.ajax({
                                url: '/parts/fetch-models-parts',
                                type: 'POST',
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    year_id: year_id,
                                    manufacture_id: manufacture_id,
                                },
                                success: function (res) {

                                    console.log(res);
                                    $('#model-select').css('display', 'block');

                                    $('#model_id').html('<option value="">Select Model</option>');
                                    $.each(res, function (key, value) {
                                        $("#model_id").append('<option value="' + value
                                            .id + '">' + value.name + '</option>');
                                    });
                                    $('#model-btn').css('display', 'block');
                                }
                            });
                        });


                        //let table_counter = 1;
                        $('#update-form').on('click', function () {
                            let part_id = $('#part').val();
                            if (part_id < 1) {
                                alert('Please select a Part');
                                return false;
                            }

                            let manufacturer_id = $(this).data('add-id');
                            let qty = parseFloat($('#qty').val()) || 1;

                            // ✅ Get current totals
                            let total_parts = parseFloat($('#todp').text().replace(/[$,]/g, '')) || 0;
                            let total_cost = parseFloat($('#total_cost').text().replace(/[$,]/g, '')) || 0;
                            let total_retail = parseFloat($('#total_retail_parts').text().replace(/[$,]/g, '')) || 0;
                            let shipping = parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) || 0;

                            // ✅ Calculate new table row number
                            let last_counter = $('#part-table tr').last().attr('id');
                            let table_counter = (last_counter && last_counter.includes("_"))
                                ? parseInt(last_counter.split("_")[1]) + 1
                                : 1;

                            let year_id = $('#year_id').val();
                            let model_id = $('#model_id').val();
                            let year_name = $('#year_name').val();
                            let model_name = $('#model_name').val();

                            $.ajax({
                                url: '/parts/api-edit-update-table/' + part_id,
                                type: 'POST',
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    quantity: qty,
                                    year_id: year_id,
                                    model_id: model_id,
                                    year: year_name,
                                    model: model_name,
                                    order_id: {{$manufacturer->order_id}},
                                    final_amount: total_parts
                                },
                                success: function (result) {
                                    let dealer_price = parseFloat(result.dealer_price);
                                    let retail_price = parseFloat(result.retail_price);
                                    let sub_total = dealer_price * qty;

                                    let dealer_price_txt = '$' + dealer_price.toFixed(2);
                                    let retail_price_txt = '$' + retail_price.toFixed(2);
                                    let sub_total_txt = '$' + sub_total.toFixed(2);

                                    // ✅ Image column
                                    let image = "";
                                    if (result.image) {
                                        image = `<a id="show-image" data-item-id="${result.id}"
                            title="${result.part_description}"
                            style="margin:0 auto;display:inline;cursor:pointer">
                            <i class="fas fa-paperclip"></i>
                         </a>`;
                                    }

                                    let color = (result.back_ordered === "Yes") ? "red" : "white";

                                    // ✅ Build table row (with Discount column)
                                    let html = `
                <tr class="data-row" id="tr_${table_counter}" data-counter="${table_counter}">
                    <td>
                        <a id="edit-item" href="javascript:;" data-item-id="${result.id}" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a> &nbsp;
                        <a class="fid" title="Delete" href="javascript:;"
                           onclick="return deletePartTableRow($(this), ${result.id}, 'part', ${result.part_option_id})"
                           id="part-table-delete" data-id="${result.id}">
                            <i class="fas fa-trash" style="color:#d52a1a"></i>
                        </a>
                    </td>
                    <td class="c">${table_counter}</td>
                    <td class="result_id" style="display:none;">${result.id}</td>
                    <td class="image">${image}</td>
                    <td class="desc">${result.part_description}</td>
                    <td class="track_id"></td>
                    <td class="mfg_part">${result.mfg_part}</td>
                    <td id="qty_${table_counter}" class="qty" data-value="${qty}" style="background:${color}">${qty}</td>
                    <td class="uom">${result.uom}</td>
                    <td class="note">${result.note}</td>
                    <td class="price text-right" id="price_${result.id}">${dealer_price_txt}</td>
                    <td class="discount text-right" data-id="${result.id}" data-type="part">-</td>
                    <td class="retailprice text-right" id="retailprice_${result.id}">${retail_price_txt}</td>
                    <td class="sub text-right" id="sub_${table_counter}">${sub_total_txt}</td>
                    <td style="display:none;" class="part_type">part</td>
                    <td style="display:none;" class="edit_id">${result.id}</td>
                </tr>`;

                                    $('#part-table').append(html);

                                    // ✅ Recalculate totals
                                    total_parts += sub_total;
                                    total_cost = total_parts + shipping;
                                    total_retail += retail_price * qty;

                                    $('#todp').text(formatNumber(total_parts));
                                    $('#total_cost').text(formatNumber(total_cost));
                                    $('#total_retail_parts').text(formatNumber(total_retail));

                                    $('#btn-show').css('display', 'block');
                                    console.log('✅ Part added successfully.');
                                },
                                error: function (xhr) {
                                    console.error('❌ Error adding part:', xhr.responseText);
                                }
                            });
                        });


                        $(document).on('click', "#custom-part", function () {

                            $(this).addClass('new-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                            var options = {
                                'backdrop': 'static'
                            };
                            $('#new-part-modal').modal(options);
                        });

                        $('#new-part-modal').on('hide.bs.modal', function () {
                            $('.new-item-trigger-clicked').removeClass('new-item-trigger-clicked')
                            $("#new-part-modal-form").trigger("reset");

                        });

                        $('#new-submit').on('click', function (event) {
                            event.preventDefault();

                            let partdesc = $('input[name="modal-input-desc-new"]').val().trim();
                            let mfgpart = $('input[name="modal-input-mfg-new"]').val().trim();
                            let quantity = parseFloat($('input[name="modal-input-qty-new"]').val()) || 1;
                            let uom = $('input[name="modal-input-uom-new"]').val().trim();
                            let mfgcommnt = $('input[name="modal-input-mfg-comment-new"]').val().trim();
                            let dealerprice = parseFloat($('input[name="modal-input-dealer_price-new"]').val());
                            let retailprice = parseFloat($('input[name="modal-input-retail_price-new"]').val());
                            //   let discountInput = $('#modal-input-discount-new').val().trim(); // 🆕 Discount
                            let order_id = {{ $manufacturer->order_id }};

                            // 🧩 Validation
                            if (!partdesc) return alert("Please enter {{ $orgsettings->part ?? 'Part' }} Description");
                            if (!dealerprice || dealerprice <= 0) return alert("Please enter a valid Dealer Price");
                            if (!retailprice || retailprice <= 0) return alert("Please enter a valid Retail Price");


                            // 🧮 Discount Handling
                            let discountValue = 0;
                            let discountType = 'flat';
                            let discountDisplay = '-';
                            let finalPrice = dealerprice;
                            /*
                                             if (discountInput !== '') {
                                                 if (discountInput.includes('%')) {
                                                     discountType = 'percent';
                                                     discountValue = parseFloat(discountInput.replace('%', '')) || 0;
                                                     if (discountValue > 100) return alert("Percentage discount cannot exceed 100%");
                                                     finalPrice = dealerprice - (dealerprice * discountValue / 100);
                                                     discountDisplay = discountValue.toFixed(2).replace(/\.00$/, '') + '%';
                                                 } else if (!isNaN(parseFloat(discountInput))) {
                                                     discountType = 'flat';
                                                     discountValue = parseFloat(discountInput);
                                                     if (discountValue > dealerprice) return alert("Flat discount cannot exceed Dealer Price");
                                                     finalPrice = dealerprice - discountValue;
                                                     discountDisplay = '$' + discountValue.toFixed(2);
                                                 }
                                             }*/

                            // ✅ Compute subtotal after discount × qty
                            let sub_total = finalPrice * quantity;

                            // 🧾 Determine next row index
                            let table_counter = 0;
                            let lastcounter = $('#part-table tr').last().attr('id');
                            if (lastcounter && lastcounter.includes("_")) {
                                table_counter = parseInt(lastcounter.split("_")[1]) + 1;
                            } else {
                                table_counter = 1;
                            }

                            // 🧩 AJAX — Save to DB
                            $.ajax({
                                url: "{{ url('PartsModelSpecs/add-specs-custom') }}",
                                type: "POST",
                                dataType: 'json',
                                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                                data: {
                                    order_id: order_id,
                                    partdesc: partdesc,
                                    mfgpart: mfgpart,
                                    mfgcommnt: mfgcommnt,
                                    quantity: quantity,
                                    uom: uom,
                                    dealerprice: dealerprice,
                                    retailprice: retailprice,
                                    discount: discountValue,
                                    discount_type: discountType,
                                    finalprice: finalPrice
                                },
                                success: function (result) {
                                    let dealer_price_txt = '$' + parseFloat(result.price).toFixed(2);
                                    let retail_price_txt = '$' + parseFloat(result.retail_price).toFixed(2);
                                    let sub_total_txt = '$' + sub_total.toFixed(2);
                                    let type = "custom";

                                    let html = `
                <tr class="data-row" id="tr_${table_counter}" data-counter="${table_counter}">
                    <td>
                        <a id="edit-item" href="javascript:;" data-item-id="${result.id}" title="Edit"><i class="fas fa-edit"></i></a>
                        &nbsp;
                        <a class="fid" title="Delete" href="javascript:;"
                           onclick="return deletePartTableRow($(this), ${result.id}, '${type}')"
                           id="part-table-delete" data-id="${result.id}">
                            <i class="far fa-trash-alt" style="color:#d52a1a"></i>
                        </a>
                    </td>
                    <td class="c">${table_counter}</td>
                    <td class="result_id" style="display:none;">${result.id}</td>
                    <td class="image"></td>
                    <td class="desc">${result.part_description}</td>
<td></td>
                    <td class="mfg_part">${result.mfg_part}</td>
                    <td id="qty_${table_counter}" class="qty" data-value="${result.qty}">${result.qty}</td>
                    <td class="uom">${result.uom}</td>
                    <td class="note">${result.mfg_comment}</td>
                    <td class="price text-right" id="price_${result.id}">${dealer_price_txt}</td>
                    <td class="discount text-right" data-id="${result.id}" data-type="custom">${discountDisplay}</td>
                    <td class="retailprice text-right" id="retailprice_${result.id}">${retail_price_txt}</td>
                    <td class="sub text-right" id="sub_${table_counter}">${sub_total_txt}</td>
                    <td style="display:none;" class="part_type">${type}</td>
                    <td style="display:none;" class="edit_id">${result.id}</td>
                </tr>
            `;

                                    $('#part-table').append(html);

                                    // ✅ Update totals
                                    let totalParts = parseFloat($('#todp').text().replace(/[$,]/g, '')) || 0;
                                    let totalCost = parseFloat($('#total_cost').text().replace(/[$,]/g, '')) || 0;
                                    let totalRetail = parseFloat($('#total_retail_parts').text().replace(/[$,]/g, '')) || 0;
                                    let totalShipping = parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) || 0;

                                    totalParts += sub_total;
                                    totalRetail += retailprice * quantity;
                                    totalCost = totalParts + totalShipping;

                                    $('#todp').text(formatNumber(totalParts));
                                    $('#total_cost').text(formatNumber(totalCost));
                                    $('#total_retail_parts').text(formatNumber(totalRetail));

                                    alert('✅ {{ $orgsettings->part ?? 'Part' }} Added Successfully');
                                },
                                error: function (xhr) {
                                    let msg = xhr.responseJSON?.message || 'Error adding part.';
                                    alert('❌ ' + msg);
                                }
                            });
                        });


                        $(document).on('click', '#show-attachment-part', function () {


                            //console.log($(this).data('itemId'));
                            var part_attachment_id = $(this).data('itemId');
                            $.ajax({
                                url: "{{url('Partapi/GetAttachments')}}",
                                type: "POST",
                                data: {
                                    part_attachment_id: part_attachment_id,
                                    _token: '{{csrf_token()}}',
                                },
                                success: function (res) {

                                    window.open(res, '_blank');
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

                        $('#edit-modal').on('show.bs.modal', function (event) {

                            var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                            var row = el.closest(".data-row");
                            var quantity = row.children(".qty").text();
                            var partid = row.children(".result_id").text();
                            var counter_id = row.children(".c").text();
                            var sub_total_count = row.children(".c").text();
                            var part_type = row.children(".part_type").text();
                            var edit_id = row.children(".edit_id").text();
                            //console.log(counter_id);
                            // fill the data in the input fields
                            $("#modal-qty").val(quantity);
                            $("#part-id").val(partid);
                            $("#counter-id").val(counter_id);
                            $("#sub_total_hidden").val(sub_total_count);
                            $("#part-type").val(part_type);
                            $("#edit-id").val(edit_id);


                        });

                        // on modal hide
                        $('#edit-modal').on('hide.bs.modal', function () {
                            $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                            $("#edit-form").trigger("reset");
                        })

                        $('#show-image-modal').on('hide.bs.modal', function () {
                            $('.show-image-trigger-clicked').removeClass('show-image-trigger-clicked')
                            //  $("#modelformoptions").trigger("reset");
                            $('#attachmentimages').html('');
                        })


                        $(document).on('click', "#show-image", function (e) {

                            $(this).addClass('show-image-trigger-clicked');
                            var dl = $(".show-image-trigger-clicked");
                            var row = dl.closest(".data-row");
                            var parts_id = dl.data('item-id');
                            //console.log(parts_id);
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
                                    $('#attachmentimages').html(res);
                                    $('#show-image-modal').modal(options)

                                }
                            });
                            e.preventDefault();

                        });


                        function formatNumber(num) {
                            return '$' + num.toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                    }
                </script>


