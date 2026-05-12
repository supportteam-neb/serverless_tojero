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
<div>Hey {{ $name }},</div>
<br>
<div>
    Your status for Warranty Claim ID: {{ $id }} has been updated to Status: {{ $status }}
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
