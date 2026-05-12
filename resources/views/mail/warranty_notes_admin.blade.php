<div>Hey {{ $name }},</div>
<br>
<div>Warranty Claim ID: {{ $content['warranty_id'] }}</div>
<div>Notes Added by {{ $content['notes_added_by'] }}: {{ $content['notes'] }} </div>
<br>
<div>Please log in to {{ env('APP_URL') }} for more details. </div>
<br>
<div>Regards,</div>
<div>{{ env('APP_NAME') }} Team</div>
