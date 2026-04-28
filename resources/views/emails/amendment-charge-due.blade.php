@component('mail::message')
# {{ $isReminder ? 'Reminder: ' : '' }}Your prescription has been amended

Your prescriber has reviewed your consultation and amended your treatment plan. A balance of **£{{ number_format($amountDifference, 2) }}** is due before we can dispatch your medication.

**Order reference:** #{{ $order->order_number ?? $order->id }}
**Amount to pay:** £{{ number_format($amountDifference, 2) }}

@component('mail::button', ['url' => $payUrl, 'color' => 'success'])
Pay the £{{ number_format($amountDifference, 2) }} now
@endcomponent

If you have any questions, reply to this email or call {{ config('seo.phone', '01623 572757') }}.

Thanks,<br>
{{ config('app.name') }}

@component('mail::subcopy')
We can't dispatch your medication until this additional amount is cleared. Your order will be held for 72 hours — after that we may need to cancel and refund the difference minus an admin fee.
@endcomponent
@endcomponent
