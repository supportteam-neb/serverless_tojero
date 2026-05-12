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
<div>Hey Team,</div>
<br>
<div>
    {{ $content['user_name'] }} has Placed a new Warranty Claim for {{ $content['brand'] }} {{ $content['year'] }} {{ $content['model'] }} Order ID: {{ $id }}.
</div>
<br>
<div>
    <div>Please log in to {{ env('APP_URL') }} for more details. </div>
</div>
<br>
<div>Regards,</div>
<div>{{ env('APP_NAME') }} Team</div>

</body>
</html>
