<div>Hey {{ $content['user_name'] }},</div>
<br>
<div>
    Your status for Prospective Dealer Form has been updated to Status: {{$content['status']}}
</div>
<br>
<div>
    <div>Please log in to {{ env('APP_URL') }} for more details. </div>
</div>
<br>
<div>Regards,</div>
<div>{{ env('APP_NAME') }} Team</div>
