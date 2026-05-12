
    <div id="notes_details" class="col-md-12">

        <div style="text-align: right;">
            <button class="btn green-btn" href="#"
                    id="add_new_notes" style="border: 1px solid #46a546 !important">Add Note
            </button>
        </div>
        <div class="table-responsive">
            <div class="">
                <span><strong>Notes</strong></span>
                {{--<button class="btn green-btn back_button btn-main" href="#"
                        id="add_new_notes" style="border: 1px solid #46a546 !important">Add Note
                </button>--}}
            </div>
            <br>
            <div class="table-responsive">
            <table class="table table-on-create" id="notes-table"
                   style="margin-top: 30px;">
                <thead class="thead-dark table-bordered">
                <tr class="">
                    <th width="5%"></th>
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
                        <td> <?php if ($warranty->status == "New (HOLD)"){ ?>{{--<a id="edit-notes" href="javascript:;"
                                                       data-item-id="{{ $option->id}}"
                                                       title="Edit"><i class="fas fa-edit"></i></a>--}}
                            &nbsp;
                            <a title="Delete" href="javascript:;"
                               onclick="return  deleteNotesRow($(this), {{ $count }})"
                               id="notes-delete">
                                <i class="fas fa-trash" style="color: #d52a1a"></i>
                            </a> <?php } ?></td>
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
    </div>


    <div class="modal fade" id="add_notes" tabindex="-1" role="dialog"
         aria-labelledby="add_notes-label"
         aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="add_notes-label">Add Note</h5>
                    <button type="button" class="close" data-dismiss="modal"
                            aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="attachment-body-content">
                    <div class="card text-white bg-dark mb-0">
                        <!-- desc -->
                        <div class="form-group">
                            <label class="col-form-label"
                                   for="modal-input-id">Note:</label>
                            <textarea class="form-control rounded-0 preserveLines"
                                      name="note-description"
                                      id="note-description" rows="10"></textarea>
                        </div><!-- /desc -->

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn green-btn" id="note-submit"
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

<script>

    $(document).ready(function () {
        function deleteNotesRow(_this, count) {

            var conf = confirm("Are you sure you want to Delete Notes ID: " + count + '?');

            if (conf == true) {


                var row = $(_this).closest(".data-row");


                var note_id = row.children(".result_id").text();

                var warranty_id = {{$warranty->id}};


                $(_this).closest('tr').remove();

                let rowCount = $('#notes-table tr').length;
                if (rowCount > 1) {
                    $('#btn-show').css('display', 'block');
                } else {
                    $('#btn-show').css('display', 'none');
                }

                $.ajax({
                    url: '/warrantyapi/delete-notes',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'note_id': note_id,
                        'warranty_id': warranty_id,
                    },
                    success: function (result) {

                        alert('Note Deleted');

                        let partscount = $('#notescount').text().replace('(', '');

                        partscount = partscount.replace(')', '');

                        let partsc = parseInt(partscount) - parseInt(1);

                        $('#notescount').text('(' + partsc + ')');

                    }
                });

            }
        }

        $(document).on('click', "#add_new_notes", function () {

            $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
            var options = {
                'backdrop': 'static'
            };
            $('#add_notes').modal(options);
        });

        $('#add_notes').on('hide.bs.modal', function () {
            $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
            $("#edit-form").trigger("reset");
        });

        $('#note-submit').on('click', function () {

            var note_desc = $("#note-description").val();

            if (note_desc == "") {
                alert('Please enter description');
                return false;
            }

            $.ajax({
                url: '/warrantyapi/add-new-note',
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    'note_desc': note_desc,
                    'warranty_id': {{$warranty->id}},
                    'user_id': {{$warranty->user_id}},
                },
                success: function (result) {


                    let table_counter = 0;
                    let last_counter = $('#notes-table tr').last().attr('id');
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

                    var datespl = result.created_at.split(" ");
                    dteSplit = datespl[0].split("-");
                    // dteSplit = datespl.split("-");
                    yr = dteSplit[0]; //special yr format, take last 2 digits
                    month = dteSplit[1];
                    day = dteSplit[2];

                    finalDate = month + "/" + day + "/" + yr;

                    let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                        '<td><!-- <a id="edit-notes" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a> --> &nbsp;' +
                        '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteNotesRow($(this), ' + table_counter + ')" id="notes-delet" data-id=' + result.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                        '<td class="c">' + table_counter + '</td>' +
                        '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                        '<td class="created_date">' + finalDate + '</td>' +
                        '<td class="created_by">' + result.name + '</td>' +
                        '<td id="notes_desc" class="notes_desc preserveLines" data-value="' + result + '">' + result.notes + '</td>' +
                        '</tr>';

                    $('#notes-table').append(html);
                    $("#note-description").val('');

                    let partscount = $('#notescount').text().replace('(', '');

                    partscount = partscount.replace(')', '');

                    let partsc = parseInt(partscount) + parseInt(1);

                    $('#notescount').text('(' + partsc + ')');

                    $.ajax({
                        url: '/warrantyapi/note-mail',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'note_id': result.id,
                            'warranty_id': {{$warranty->id}},
                            'user_id': {{$warranty->user_id}},
                        },
                        success: function (result) {


                        }
                    });
                }
            });

        });

    });
</script>
