<div>Hey {{ $content['notes_added_by'] }},</div>
<br>

<div>{{ $content['notes_added_by'] }} has added notes in the Prospective Dealer Form: {{ $content['notes'] }} </div>
<br>
<div>Please log in to {{ env('APP_URL') }} for more details. </div>
<br>
<div>Regards,</div>
<div>{{ env('APP_NAME') }} Team</div>
