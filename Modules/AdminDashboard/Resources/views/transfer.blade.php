<div class="container">
    <div class="justify-content-center">
    <div id="tsucess" class="alert alert-success" style="display: none"></div>
        <div class='col-sm-12 row'>
            <div class='col-sm-4'>
                <div class="form-group">
            <label for="name"><strong>Current User :</strong></label>

            <input type="text" readonly for="name" class="form-control" value="{{$order->name}}" />

        </div>
    </div>

            <div class='col-sm-4'>
                <div class="form-group">
            <label for="name"><strong>Transfer/Copy : </strong></label>
            <select id="action" class="form-control" name="action"  required>
                <option value="">Select</option>

                <option value="transfer">Transfer</option>

                <option value="copy">Copy</option>

            </select>
        </div>
    </div>
            <div class='col-sm-4'>
                <div class="form-group">
                    <label for="name"><strong>To : </strong></label>
                    <select id="users" class="form-control" name="users" required>
                        <option value="">Select User</option>
                        @foreach ($users as $key => $user)
                            <option value="{{$user->id}}">
                                {{$user->name}}
                            </option>
                        @endforeach
                    </select>
                </div></div>

</div>

            <div class="text-center">
                <div class="form-group">
                    <button type="submit" class="btn btn-primary" id="update-transfer">Update</button>
                </div></div>


    </div></div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
    $(document).ready(function () {

        $('#update-transfer').on('click', function (e) {


            var selected_user = $('#users option:selected').val();
            var selected_action = $('#action option:selected').val();
            var selected_username = $('#users option:selected').text();

            if(selected_action == ""){

                alert('Please Select to Transfer/Copy');
                return false;
            }
            if(selected_user == ""){

                alert('Please Select a User');

                return false;
            }
            if (confirm("Are you sure? " + selected_action)) {
                $.ajax({
                    url: "{{url('product/UpdateTransfer')}}",
                    type: "POST",
                    data: {
                        order_id: <?=$order->order_id?>,
                        selected_user: selected_user,
                        selected_action: selected_action,
                        selected_username: selected_username,
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'json',
                    success: function (res) {

                        $("#tsucess").css("display", "block");
                        $('#tsucess').html('<p>Order Transfered to ' + selected_username + '</p>');

                       // return false;
                    }
                });

                var delay = 300;
                setTimeout(function(){ window.location = '/admindashboard'; }, delay);
            }
            e.preventDefault();
        });

    });
</script>
