@component('mail::message')
# Time to reorder your {{ $reminder->medication_name }}

@if($daysUntilRunout <= 0)
Based on our records your current supply of **{{ $reminder->medication_name }}** has now run out.
@elseif($daysUntilRunout === 1)
Based on our records your current supply of **{{ $reminder->medication_name }}** will run out **tomorrow**.
@else
Based on our records your current supply of **{{ $reminder->medication_name }}** will run out in **{{ $daysUntilRunout }} days** (around {{ \Carbon\Carbon::parse($reminder->expected_runout_at)->format('D j M') }}).
@endif

To avoid a gap in treatment, you can request a repeat prescription now. We'll copy your previous consultation forward, ask if anything has changed, and send it to one of our prescribers for review.

@component('mail::button', ['url' => $reorderUrl, 'color' => 'success'])
Request repeat prescription
@endcomponent

**What happens next:**
- Complete the short follow-up (takes ~2 minutes)
- Pay at checkout
- Our prescriber reviews — usually same day
- Medication is dispatched once approved

Need to change your dose or stop treatment? You'll be able to tell your prescriber on the follow-up.

Not planning to reorder? [Dismiss this reminder]({{ $dismissUrl }})

Thanks,<br>
{{ config('app.name') }}

@component('mail::subcopy')
This reminder was sent because we estimated your supply from order #{{ $reminder->order_id }} would be running low. If you've already started a different treatment or no longer need this medication, just dismiss this reminder.
@endcomponent
@endcomponent
