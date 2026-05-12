
<!doctype html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>Simple Transactional Email</title>
    <style>

    </style>
</head>
<body>
<div>Hey {{--{{ $content['user_name'] }}--}} Team,</div>
<br>
<div>


    {{ $content['user_name'] }}  ({{ $content['user_email'] }}) has removed interest in Boat Order ID: {{ $content['order_id'] }} on Marketplace.

</div>
<br>
<div>Please log in to {{ env('APP_URL') }} for more details. </div>
<br>
<div>Regards,</div>
<div>{{ env('APP_NAME') }} Team</div>


</body>
</html>
