<!doctype html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>Simple Transactional Email</title>
    <style>
        .col-p p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
<div class="col-p">
    <h3>Welcome to {{ env('APP_NAME') }}</h3>
    <div class="col-p">
        <p>Dear {{ ucfirst($name) }}</p>
        <br>
        <p>
            Tige/ATX will use {{ env('APP_NAME') }} for Boat Ordering and Registration only, no claims or parts orders will be
            processed in {{ env('APP_NAME') }} at this time.
            All current, received and existing orders have already been put in the system for you.
        </p>
        <br>
        <p>
            You will now be able to see and keep track of when orders are Confirmed, are in Pre-Production and
            Production, and Estimated Shipping dates.
        </p>
        <br>
        <p>
            Moving forward, for all the future orders you will now be able to Create and Edit yourself through {{ env('APP_NAME') }}.
            We are continuously working on improving the Platform, so keep sure to check out our new feature.
        </p>
        <br>
        <p>Please find the below link to the log in portal.</p>
        <p><a href="{{ url('login') }}">Login</a></p>
        <br>
        <p>Your log in details are</p>
        <p>Email: {{ $email }}</p>
        <p>Password: {{ $password }}</p>
        <br>
        <p>We encourage you to familiarize yourself with the system, since using it is the best way to become
            comfortable with it.
        </p>
        <br><br>
        <p>Please make sure you tick the reCAPTCHA before you click the “Login” button.</p>
        <img class="text-center" style="text-align: center"
             src="<?php echo $message->embed(storage_path('app/public/email/sign_in_begin.png')) ?>">
        <br><br>
        <img src="<?php echo $message->embed(storage_path('app/public/email/sign_in_captcha.png')) ?>">
        <p>Once you have then logged in you will be able to see the list of orders here.</p>
        <img src="<?php echo $message->embed(storage_path('app/public/email/boat_orders.png')) ?>">

        <p>To place a new order you simply click “New Orders”</p>
        <img src="<?php echo $message->embed(storage_path('app/public/email/new_order.png')) ?>">
        <p>Once you have clicked “New Orders” you then select which boat you would like to order
            Tige or ATX
        </p>
        <img src="<?php echo $message->embed(storage_path('app/public/email/create_orders.png')) ?>">
        <p>Then you select the year for eg “2022”</p>
        <img src="<?php echo $message->embed(storage_path('app/public/email/order_select_model.png')) ?>">
        <br>
        <img src="<?php echo $message->embed(storage_path('app/public/email/order_year.png')) ?>">

        <p>Then you simply select which model of boat you will be ordering eg Tige 25ZX</p>
        <img src="<?php echo $message->embed(storage_path('app/public/email/order_model.png')) ?>">
        <p>Once you have selected the model the order form with options will appear below..</p>
        <img src="<?php echo $message->embed(storage_path('app/public/email/order_list.png')) ?>">
        <p>Once your order form is filled out accordingly. You can then “Save for Later”</p>
        <img src="<?php echo $message->embed(storage_path('app/public/email/order_btn_1.png')) ?>">
        <p>Or send your order through by clicking “Submit”</p>
        <img src="<?php echo $message->embed(storage_path('app/public/email/order_btn_2.png')) ?>">
        <p>To edit an order that is not yet confirmed or an order that needs to be edited before production - you simply
            click here</p>
        <img src="<?php echo $message->embed(storage_path('app/public/email/order_edit.png')) ?>">
        <p>To delete an order that is not yet confirmed you click here..</p>
        <img src="<?php echo $message->embed(storage_path('app/public/email/order_delete.png')) ?>">
        <br>
        <p>Please let us know if you have any questions.</p>
        <br>
        <p>Regards,</p>
        <p>{{ env('APP_NAME') }} Support Team</p>

    </div>
</div>
</body>
</html>
